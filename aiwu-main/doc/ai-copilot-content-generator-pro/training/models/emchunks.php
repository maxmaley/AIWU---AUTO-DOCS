<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicEmchunksModel extends WaicModel {
	private $aiProvider = null;
	private $vectorModel = null;
	
	public function __construct() {
		$this->_setTbl('em_chunks');
	}
	public function getStatuses( $st = null ) {
		$statuses = array(
			0 => __('New', 'ai-copilot-content-generator'),
			1 => __('Waiting', 'ai-copilot-content-generator'),
			2 => __('Processing', 'ai-copilot-content-generator'),
			3 => __('Converted to Vector', 'ai-copilot-content-generator'),
			4 => __('Pushed to Vector DB', 'ai-copilot-content-generator'),
			7 => __('Error', 'ai-copilot-content-generator'),
			8 => __('Pause', 'ai-copilot-content-generator'),
			9 => __('Canceled', 'ai-copilot-content-generator'),
		);
		return is_null($st) ? $statuses : ( isset($statuses[$st]) ? $statuses[$st] : '' );
	}
	public function createTable() {
		if (!WaicDb::exist('@__em_chunks')) {
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__em_chunks` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`em_id` INT NOT NULL DEFAULT 0,
				`chunk` MEDIUMTEXT NOT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 0,
				`start` TIMESTAMP NULL,
				`end` TIMESTAMP NULL,
				`step` MEDIUMINT NOT NULL DEFAULT 0,
				`steps` MEDIUMINT NOT NULL DEFAULT 0,
				`updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
				`flag` TINYINT NOT NULL DEFAULT 0,
				`tokens` MEDIUMINT NOT NULL DEFAULT 0,
				`results` MEDIUMTEXT NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `em_id` (`em_id`)
			) DEFAULT CHARSET=utf8mb4;"));
		}
	}
	public function createChunks( $emId, $insert ) {
		$emId = (int) $emId;

		$query = '';
		foreach ($insert as $data) {
			$query .= '(' . $emId . ",'" . esc_sql(WaicUtils::getArrayValue($data, 0)) . "'," . WaicUtils::getArrayValue($data, 1, 0, 1) . ', 2),';
		}
		if (!empty($query)) {
			WaicDb::query('INSERT INTO @__em_chunks (em_id, chunk, tokens, steps) VALUES ' . substr($query, 0, -1));
		}
		
		return true;
	}
	public function getData( $dsId ) {
		$dsId = (int) $dsId;
		return $this->setWhere(array('ds_id' => $dsId))->getFromTbl();
	}
	public function getChunk( $id ) {
		$id = (int) $id;
		if (empty($id)) {
			return array();
		}
		$chunk = $this->getById($id);
		if ($chunk) {
			$chunk['results'] = WaicUtils::jsonDecode($chunk['results']);
		}
		return $chunk;
	}
	public function clearData( $emId ) {
		$emId = (int) $emId;
		$this->delete(array('em_id' => $emId));
		return true;
	}
	public function updateResults( $id, $params = array() ) {
		$id = (int) $id;
		$columns = $params;
		if (!empty($columns['results'])) {
			$columns['results'] = WaicUtils::jsonEncode($columns['results']);
		}
		$columns['updated'] = WaicUtils::getTimestampDB();
		$this->updateById($columns, $id);
		
		return $id;
	}
	
	public function getChunksResultsList( $params, $emId = 0 ) {
		$emId = (int) $emId;
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$orderBy = 'id';
		$sortOrder = 'ASC';
		//$model = WaicFrame::_()->getModule('postscreate')->getModel();
		$this->setWhere(array('em_id' => $emId));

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
			
			$statuses = $this->getStatuses();
			foreach ($data as $chunk) {
				$id = $chunk['id'];
				$status = $chunk['status'];
				//$results = WaicUtils::jsonDecode($post['results']);

				$rows[] = array(
					$id,
					WaicUtils::mbsubstr($chunk['chunk'], 0, 100) . '...',
					$chunk['tokens'],
					empty($statuses[$status]) ? '' : $statuses[$status],
					'<a href="#" class="waic-result-preview" data-post="' . esc_attr($id) . '" data-post-status="' . esc_attr($status) . '" data-can-publish="0">' . $view . '</a>',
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
	/*public function stopEtap( $id ) {
		$id = (int) $id;
		$t = WaicUtils::getTimestampDB();
		$params = array(
			'updated' => $t,
			'end' => $t,
			'status' => 4,
		);
		return $id;
	}*/
	public function resetEtaps( $emId ) {
		$this->update(array('flag' => 0), array('em_id' => $emId));
		return true;
	}
	public function getEtapForGeneration( $emId ) {
		$chunk = $this->setWhere(array('em_id' => $emId, 'flag' => 0))->addWhere('status IN (0,1,2,3,7,8)')
			->setSortOrder('id')->setLimit(1)->getFromTbl(array('return' => 'row'));

		return $chunk ? $chunk : false;
	}
	public function getGeneratedSteps( $taskId ) {
		$steps = WaicDb::get('SELECT sum(step) FROM `@__em_chunks` WHERE em_id=' . $taskId, 'one');
		return $steps ? (int) $steps : 0;
	}
	
	public function doTrainEmbedding( $taskId, $embed, $aiProvider ) {
		$emId = (int) $embed['id'];
		WaicFrame::_()->saveDebugLogging('Start Train Embedding ID=' . $emId);
		$params = WaicUtils::getArrayValue($embed, 'params', array(), 2);
		
		$this->aiProvider = $aiProvider;
		//$this->aiProvider->setApiOptions(array('model' => $embed['model']));
		
		$vector = WaicUtils::getArrayValue($embed, 'vector');
		$vectorModel = $this->getModule()->getModel($vector);
		if (!$vectorModel) {
			WaicFrame::_()->pushError(esc_html__('Not supported Vector DB', 'ai-copilot-content-generator'));
			return false;
		}
		
		//$params = WaicUtils::getArrayValue($params, $vector, array(), 2);
		if (!$vectorModel->controlParameters(WaicUtils::getArrayValue($params, $vector, array(), 2), true, true)) {
			return false;
		}
		$this->vectorModel = $vectorModel;
		$result = false;
		$this->resetEtaps($emId);
		do {
			$etap = $this->getEtapForGeneration($emId);
			if ($etap) {
				$taskSteps = $this->getGeneratedSteps($emId);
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

		if ($this->isAllTrained($emId)) {
			$result = 4;
		}
		$params = array('status' => $result);
		WaicFrame::_()->saveDebugLogging('Stop train Embedding ID=' . $emId . '. Set status=' . $result);

		return $params;
	}
	public function isAllTrained( $emId ) {
		$result = $this->setSelectFields('id')->setWhere(array('em_id' => $emId))->addWhere('status not in (4,9)')->setLimit(1)->getFromTbl(array('return' => 'one'));
		return empty($result) || is_null($result);
	}
	public function doGenerationEtap( $etap, $taskId, $taskSteps ) {
		$id = $etap['id'];
		WaicFrame::_()->saveDebugLogging('Start train for chunk ID=' . $id);
		$this->startEtap($id);

		$taskModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
		$workspace = WaicFrame::_()->getModule('workspace')->getModel('workspace');
		
		$status = $etap['status'];
		if (3 == $status) {
			$results = WaicUtils::jsonDecode($etap['results']);
		}
		else {
			$results = false;
			if (!empty($etap['chunk'])) {
				$result = $this->aiProvider->sendEmbeddings(array('input' => $etap['chunk']));
				if ($result['error']) {
					$this->updateResults($id, array('results' => array($result['msg']), 'status' => 7));
					return 7;
				}
				$results = array();
				if (isset($result['data']) && is_array($result['data'])) { 
					foreach($result['data'] as $embedding) {
						if (isset($embedding->embedding) && is_array($embedding->embedding)) { 
							$results = array_merge($results, $embedding->embedding);
						}
					}
				}
				//$readySteps++;
				$status = 3;
				$this->updateResults($id, array('results' => $results, 'step' => 1, 'status' => $status));
				if ($workspace->controlStop($taskId)) {
					return 8;
				}
				$taskSteps++;
				$taskModel->updateTask($taskId, array('step' => $taskSteps));
			}
		}
		if (3 == $status && !empty($results)) {
			if (!$this->vectorModel->pushVectors($results, array('text' => $etap['chunk']))) {
				$this->updateResults($id, array('results' => array(WaicFrame::_()->getLastError()), 'status' => 7));
				return 7;
			}
			$status = 4;
			$this->updateResults($id, array('step' => 2, 'status' => $status, 'end' => WaicUtils::getTimestampDB()));
		
			if ($workspace->controlStop($taskId)) {
				return 8;
			}
			$taskSteps++;
			$taskModel->updateTask($taskId, array('step' => $taskSteps));
		}
		WaicFrame::_()->saveDebugLogging('Stop train for chunk ID=' . $id);
		
		return $status;
	}
}
