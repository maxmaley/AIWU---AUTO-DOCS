<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicDspostsModel extends WaicModel {
	private $aiProvider = null;
	
	public function __construct() {
		$this->_setTbl('ds_posts');
	}
	public function getStatuses( $st = null ) {
		$statuses = array(
			0 => __('New', 'ai-copilot-content-generator'),
			1 => __('Waiting', 'ai-copilot-content-generator'),
			2 => __('Processing', 'ai-copilot-content-generator'),
			3 => __('Generated', 'ai-copilot-content-generator'),
			4 => __('Published', 'ai-copilot-content-generator'),
			7 => __('Error', 'ai-copilot-content-generator'),
			8 => __('Pause', 'ai-copilot-content-generator'),
			9 => __('Canceled', 'ai-copilot-content-generator'),
		);
		return is_null($st) ? $statuses : ( isset($statuses[$st]) ? $statuses[$st] : '' );
	}
	public function createTable() {
		if (!WaicDb::exist('@__ds_posts')) {
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__ds_posts` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`ds_id` INT NOT NULL DEFAULT 0,
				`post_id` INT NOT NULL DEFAULT 0,
				`format` TINYINT(1) NOT NULL DEFAULT 0,
				`prompt` MEDIUMTEXT NOT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 0,
				`start` TIMESTAMP NULL,
				`end` TIMESTAMP NULL,
				`updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
				`flag` TINYINT NOT NULL DEFAULT 0,
				`results` MEDIUMTEXT NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `ds_id` (`ds_id`)
			) DEFAULT CHARSET=utf8mb4;"));
		}
	}
	public function createDSPost( $dsId, $postId, $format, $prompt ) {
		$columns = array(
			'ds_id' => (int) $dsId,
			'post_id' => (int) $postId,
			'format' => (int) $format,
			'prompt' => esc_sql($prompt),//base64_encode($prompt),
		);
		$id = $this->insert($columns);
	
		return $id;
	}
	/*public function getData( $dsId ) {
		$dsId = (int) $dsId;
		return $this->setWhere(array('ds_id' => $dsId))->getFromTbl();
	}*/
	public function getPost( $id ) {
		$id = (int) $id;
		if (empty($id)) {
			return array();
		}
		$data = $this->getById($id);
		if ($data) {
			$data['results'] = WaicUtils::jsonDecode($data['results']);
		}
		return $data;
	}
	public function clearData( $dsId ) {
		$dsId = (int) $dsId;
		$this->delete(array('ds_id' => $dsId));
		return true;
	}
	public function updateResults( $id, $params = array() ) {
		$id = (int) $id;
		$columns = $params;
		if (isset($columns['results'])) {
			if (empty($columns['results'])) {
				$columns['results']  = '';
			} else {
				$columns['results'] = esc_sql(WaicUtils::jsonEncode($columns['results']));
			}
			
		}
		$columns['updated'] = WaicUtils::getTimestampDB();
		
		$this->updateById($columns, $id);
		
		return $id;
	}
	
	public function getPostResultsList( $params, $dsId = 0 ) {
		$dsId = (int) $dsId;
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$orderBy = 'id';
		$sortOrder = 'ASC';
		//$model = WaicFrame::_()->getModule('postscreate')->getModel();
		$this->setWhere(array('ds_id' => $dsId));

		// Get total pages count for current request
		$totalCount = $this->getCount(array('clear' => array('selectFields')));
		if ($length > 0) {
			if ($start >= $totalCount) {
				$start = 0;
			}
			$this->setLimit($start . ', ' . $length);
		}

		$this->setOrderBy($orderBy)->setSortOrder($sortOrder);
		$data = $this->getFromTbl();
		
		$rows = array();
		if (!empty($data)) {
			$view = esc_html__('view', 'ai-copilot-content-generator');
			$contentTypes = $this->getModule()->getModel('datasets')->getContentTypes();
			
			$statuses = $this->getStatuses();
			foreach ($data as $post) {
				$id = $post['id'];
				$status = $post['status'];
				$postId = WaicUtils::getArrayValue($post, 'post_id');
				$postObj = get_post($postId);
				if (!$postObj) {
					continue;
				}
				$postType = $postObj->post_type;
				//$results = WaicUtils::jsonDecode($post['results']);

				$rows[] = array(
					$id,
					//WaicUtils::mbsubstr($chunk['chunk'], 0, 100) . '...',
					'<a href="' . esc_url(get_post_permalink($postId)) . '" target="_blank" class="waic-post-link">' . esc_html($postObj->post_title) . '</a>',
					empty($contentTypes[$postType]) ? '' : $contentTypes[$postType],
					empty($statuses[$status]) ? '' : $statuses[$status],
					( 3 == $status || 7 == $status ? '<a href="#" class="waic-result-preview" data-post="' . esc_attr($id) . '" data-post-status="' . esc_attr($status) . '" data-can-publish="0">' . $view . '</a>' : '' ),
				);
			}
		}
		return array(
			'data' => $rows,
			'total' => $totalCount,
		);
	}
	public function startEtap( $id ) {
		$id = (int) $id;
		$t = WaicUtils::getTimestampDB();
		$params = array(
			'updated' => $t,
			'start' => $t,
			'end' => null,
			'status' => 2,
			'flag' => 1,
		);
		$this->updateById($params, $id);
		
		return $id;
	}

	public function resetEtaps( $dsId ) {
		$this->update(array('flag' => 0), array('ds_id' => $dsId));
		return true;
	}
	public function getEtapForGeneration( $dsId ) {
		$post = $this->setWhere(array('ds_id' => $dsId, 'flag' => 0))->addWhere('status IN (0,1,2,7,8)')
			->setSortOrder('id')->setLimit(1)->getFromTbl(array('return' => 'row'));

		return $post ? $post : false;
	}
	public function getGeneratedSteps( $dsId ) {
		$steps = WaicDb::get('SELECT count(*) FROM `@__ds_posts` WHERE ds_id=' . $dsId . ' AND status IN (3,4)', 'one');
		return $steps ? (int) $steps : 0;
	}
	
	public function doTrainDataset( $taskId, $dataset, $aiProvider ) {
		$dsId = (int) $dataset['id'];
		WaicFrame::_()->saveDebugLogging('Start Train Dataset ID=' . $dsId);
		//$params = WaicUtils::getArrayValue($dataset, 'params', array(), 2);
		
		$this->aiProvider = $aiProvider;
		//$this->aiProvider->setApiOptions(array('model' => $embed['model']));
		
		$result = false;
		$this->resetEtaps($dsId);
		do {
			$etap = $this->getEtapForGeneration($dsId);
			if ($etap) {
				$taskSteps = $this->getGeneratedSteps($dsId);
				$result = $this->doGenerationEtap($etap, $taskId, $taskSteps);
		
				if (false === $result) {
					$result = 7;
					break;
				}
				if (8 === $result || 7 === $result) {
					break;
				}
			} else {
				$result = 3;
				break;
			}
		} while (true);
		
		if (3 == $result && $this->publishData($dsId)) {
			$result = 4;
		}
		$params = array('status' => $result);
		WaicFrame::_()->saveDebugLogging('Stop train dataset ID=' . $dsId . '. Set status=' . $result);

		return $params;
	}
	public function doGenerationEtap( $etap, $taskId, $taskSteps ) {
		$id = $etap['id'];
		
		if (empty($etap['prompt'])) {
			$this->updateResults($id, array('results' => array('Empty prompt'), 'status' => 7));
			return 7;
		}
		
		WaicFrame::_()->saveDebugLogging('Start train for etap ID=' . $id);
		$this->startEtap($id);

		$taskModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
		$workspace = WaicFrame::_()->getModule('workspace')->getModel('workspace');
		
		$result = $this->aiProvider->getText(array('prompt' => $etap['prompt']));
		if ($result['error']) {
			$this->updateResults($id, array('results' => array($result['msg']), 'status' => 7));
			return 7;
		}
		$results = array();
		if (isset($result['data'])) {
			$data = $this->controlResultText($result['data']);
			if (empty($etap['format'])) {
				$results[] = array($data, '');
			} else {
				$arr = json_decode($data);
				if (is_array($arr)) {
					foreach ($arr as $a) {
						if (!empty($a->prompt) && !empty($a->completion)) {
							$results[] = array($a->prompt, $a->completion);
						}
					}
				}
			}
		}
		if (empty($results)) {
			$this->updateResults($id, array('results' => array('Error return format from Open AI'), 'status' => 7));
			return 7;
		}
		$status = 3;
		$this->updateResults($id, array('results' => $results, 'status' => $status));
		if ($workspace->controlStop($taskId)) {
			return 8;
		}
		$taskSteps++;
		$taskModel->updateTask($taskId, array('step' => $taskSteps));
		WaicFrame::_()->saveDebugLogging('Stop train for etap ID=' . $id);
		
		return $status;
	}
	public function controlResultText( $str ) {
		return stripslashes(str_replace(array('```html', '```json', '```', '\r\n', '\n'), array('', '', '', '', ''), $str));
	}
	public function isAllTrained( $dsId ) {
		$result = $this->setSelectFields('id')->setWhere(array('ds_id' => $dsId))->addWhere('status not in (3,4,9)')->setLimit(1)->getFromTbl(array('return' => 'one'));
		
		return empty($result) || is_null($result);
	}
	public function publishData( $dsId ) {
		if (!$this->isAllTrained($dsId)) {
			return false;
		}
		$datasetModel = $this->getModule()->getModel('datasets');
		$dataset = $datasetModel->getDataset($dsId);
		if (!$dataset) {
			return false;
		}
		$format = $dataset['format'];
		$isOne = empty($format);
		$tokens = 0;
		
		$data = $this->setSelectFields('results')->setWhere(array('ds_id' => $dsId, 'status' => 3))->getFromTbl();
		if (is_array($data)) {
			$dsdataModel = $this->getModule()->getModel('dsdata');
			$dsdataModel->clearData($dsId);
			if ($isOne) {
				$str = '';
			}
			foreach ($data as $post) {
				$results = json_decode($post['results']);
				if (!is_array($results)) {
					continue;
				}
				if ($isOne) {
					if (!empty($results[0][0])) {
						$str .= $results[0][0] . PHP_EOL;
					}
				} else {
					$dsdataModel->saveData($dsId, $results);
					$tokens += $datasetModel->calcDatasetTokens($results, true);
				}
			}
			if ($isOne && !empty($str)) {
				$arr = array(array($str, ''));
				$dsdataModel->saveData($dsId, $arr);
				$tokens = $datasetModel->calcDatasetTokens($arr, true);
			}
		}
		$columns = array (
			'updated' => WaicUtils::getTimestampDB(),
			'status' => 3,
			'tokens' => $tokens,
		);
		$datasetModel->updateById($columns, $dsId);
		return true;
	}
}
