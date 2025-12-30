<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicTrainingModel extends WaicModel {
	// cnt = tokens for FT, chunks for Embeddings

	public function __construct() {
		$this->_setTbl('training');
	}
	public function getStatuses( $k = null ) {
		$statuses = array(
			0 => __('New', 'ai-copilot-content-generator'),
			1 => __('Waiting', 'ai-copilot-content-generator'),
			2 => __('Training', 'ai-copilot-content-generator'),
			3 => __('Ready', 'ai-copilot-content-generator'),
			4 => __('In Use', 'ai-copilot-content-generator'),
			7 => __('Error', 'ai-copilot-content-generator'),
			8 => __('Pause', 'ai-copilot-content-generator'),
			9 => __('Canceled', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $statuses : ( isset($statuses[$k]) ? $statuses[$k] : '' );
	}
	public function canUnpublish() {
		return false;
	}
	public function getTypes( $k = null ) {
		$types = array(
			0 => __('Fine-tuned Model', 'ai-copilot-content-generator'),
			1 => __('Embeddings', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $types : ( isset($types[$k]) ? $types[$k] : '' );
	}
	public function getBaseModels( $k = null ) {
		$models = array(
			'gpt-4.1-2025-04-14' => 'gpt-4.1-2025-04-14',
			'gpt-4.1-mini-2025-04-14' => 'gpt-4.1-mini-2025-04-14',
			'gpt-4o-2024-08-06' => 'gpt-4o-2024-08-06',
			'gpt-4o-mini-2024-07-18' => 'gpt-4o-mini-2024-07-18',
		);
		return is_null($k) ? $models : ( isset($models[$k]) ? $models[$k] : '' );
	}
	
	public function getModel( $id ) {
		$id = (int) $id;
		if (empty($id)) {
			return array();
		}
		$model = $this->getById($id);
		if ($model) {
			$model['params'] = WaicUtils::jsonDecode($model['params']);
		}
		return $model;
	}
	
	public function getModelsPage( $params, $objType = 0 ) {
		
		$this->checkRunningFineTunes();
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$order = WaicUtils::getArrayValue($params, 'order', array(), 2);
		$orderBy = 0;
		$sortOrder = 'DESC';
		$isEmbed = ( 1 == $objType );
		$module = WaicFrame::_()->getModule('training');
		if ($isEmbed) { 
			$orders = array('id', 'id', 'title', 'model', 'id', 'cnt', 'vector', 'status', 'created');
			$vectors = $module->getModel('embeddings')->getDbVectors();
		} else {
			$orders = array('id', 'id', 'title', 'model', 'id', 'cnt', 'status', 'created');
		}
		if (isset($order[0])) {
			$orderBy = WaicUtils::getArrayValue($order[0], 'column', $orderBy, 1);
			$sortOrder = WaicUtils::getArrayValue($order[0], 'dir', $sortOrder);
		}

		// Get total pages count for current request
		$totalCount = $this->addWhere(array('obj_type' => $objType))->getCount(array('clear' => array('selectFields')));
		if ($length > 0) {
			if ($start >= $totalCount) {
				$start = 0;
			}
			$this->setLimit($start . ', ' . $length);
		}
		if (!isset($orders[$orderBy])) {
			$orderBy = 6;
		}

		$this->setOrderBy($orders[$orderBy])->setSortOrder($sortOrder);
		$models = $this->getFromTbl();
		
		$rows = array();
		
		if (!empty($models)) {

			$datasets = $module->getModel('datasets')->getDatasetsList(false, false);
			$relations = $module->getModel('relations');
			$statuses = $this->getStatuses();

			foreach ($models as $model) {
				$id = $model['id'];
				$status = $model['status'];
				$url = esc_url($module->getTrainingUrl($isEmbed ? 'em' : 'ft', $id));
				$dsIds = $relations->getDatasetsIds($id);
				$list = '';
				foreach ($dsIds as $dsId) {
					$list .= ( isset($datasets[$dsId]) ? $datasets[$dsId] . ', ' : '');
				}
				
				$row = array(
					'<input type="checkbox" class="waicCheckOne" data-id="' . $id . '">',
					$id,
					'<a href="' . $url . '" class="waic-edit-link">' . ( empty($model['title']) ? '???' : $model['title'] ) . '</a>',
					$model['model'],
					( empty($list) ? '' : substr($list, 0, -2) ),
					$model['cnt'],
				);
				if ($isEmbed) {
					$row[] = ( empty($vectors[$model['vector']]) ? $model['vector'] : $vectors[$model['vector']] );
				}
				$row[] = $statuses[$status] . ( 7 == $status && !empty($model['message']) ? ' <img src="' . esc_url(WAIC_IMG_PATH . '/info.png') . '" class="wbw-tooltip" title="' . esc_attr($model['message']) . '">' : '' );
				$row[] = $model['created'];

				$rows[] = $row;
			}
		}
		return array(
			'data' => $rows,
			'total' => $totalCount,
		);
	}
	public function getModelsList( $objType, $status, $withKey = false ) {
		$where = array();
		if (false !== $objType) {
			$where['obj_type'] = (int) $objType;
		}
		if (false !== $status) {
			$where['status'] = (int) $status;
		}
		$ident = $withKey ? 'obj_key' : 'id';
		$models = $this->setSelectFields('id, title, obj_type, obj_key')->setWhere($where)->getFromTbl();
		$list = array(array(), array());
		if ($models && is_array($models)) {
			foreach ($models as $d) {
				$list[$d['obj_type']][$d[$ident]] = $d['title'];
			}
		}
		return $list;
	}
	public function updateTitle( $id, $title ) {
		$id = (int) $id;
		$title = strip_tags(str_replace(array('"', "'"), array('', ''), stripslashes($title)));
		$this->updateById(array('title' => $title), $id);
		
		return $title;
	}
	public function controlParameters( $params, &$error = '' ) {
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		$model = WaicUtils::getArrayValue($params, 'model');
		
		if (empty($model)) {
			$error = $e . ': ' . __('Base model', 'ai-copilot-content-generator');
			return false;
		}
		
		$datasets = WaicUtils::getArrayValue($params, 'datasets', array(), 2);
		if (empty($datasets)) {
			$error = $e . ': ' . __('Dataset selection', 'ai-copilot-content-generator');
			return false;
		}
		return true;
	}

	public function createModel( $id, $params ) {
		$id = (int) $id;
		$title = sanitize_text_field(WaicUtils::getArrayValue($params, 'ft_title'));
		if (empty($title)) {
			$title = 'Model ' . gmdate('Y-m-d-h-i-s');
		}
		unset($params['ft_title']);
		$columns = array(
			'author' => get_current_user_id(),
			'obj_type' => 0,
			'title' => $title,
			'engine' => 'open-ai',
			'model' => WaicUtils::getArrayValue($params, 'model'),
			'params' => WaicUtils::jsonEncode($params, true),
			'status' => 0,
			'message' => '',
			'obj_key' => '',
			'file_id' => '',
			'job_id' => '',
		);

		if (empty($id)) {
			$id = $this->insert($columns);
		} else {
			$columns['updated'] = WaicUtils::getTimestampDB();
			$this->updateById($columns, $id);
		}
		if (!empty($id)) {
			$datasets = WaicUtils::getArrayValue($params, 'datasets', array(), 2);
			$this->getModule()->getModel('relations')->saveData($id, $datasets);
			if (!empty($datasets)) {
				return $this->doFineTunedModel($id, $datasets);
			}
		}

		return $id;
	}
	public function doFineTunedModel( $id, $datasets ) {
		$model = $this->getModel($id);
		if (empty($model)) {
			WaicFrame::_()->pushError(esc_html__('Model not found', 'ai-copilot-content-generator'));
			return false;
		}
		if (empty($datasets) || !is_array($datasets)) {
			WaicFrame::_()->pushError(esc_html__('Datasets data not found', 'ai-copilot-content-generator'));
			return false;
		}
		$file = '';
		$dataModel = $this->getModule()->getModel('dsdata');
		foreach ($datasets as $dsId) {
			$data = $dataModel->getData($dsId);
			if ($data) {
				foreach ($data as $paar) {
					if (!empty($paar['prompt']) && !empty($paar['completion'])) {
						//$file .= json_encode(array('prompt' => $paar['prompt'], 'completion' => $paar['completion'])) . PHP_EOL;
						$file .= json_encode(array(
							'messages' => array(
								array(
									'role' => 'user', 
									'content' => $paar['prompt'],
								),
								array(
									'role' => 'assistant', 
									'content' => $paar['completion'],
								),
							),
						)) . PHP_EOL;
					}
				}
			}
		}
		if (empty($file)) {
			WaicFrame::_()->pushError(esc_html__('Datasets data not valid.', 'ai-copilot-content-generator'));
			return false;
		}
		//$workspace = WaicFrame::_()->getModule('workspace');
		//$task = $workspace
		$apiOptions = array('engine' => 'open-ai', 'model' => $model['model']);
		$aiProvider = WaicFrame::_()->getModule('workspace')->getModel('aiprovider')->getInstance($apiOptions);
		if (!$aiProvider) {
			return false;
		}
		$aiProvider->init();
		$aiProvider->setFeature('training');
		$aiProvider->setSaveError(false);

		if (!$aiProvider->setApiOptions($apiOptions)) {
			return false;
		}
		
		$opts = array(
			'file_name' => 'dataset.jsonl',
			'file_data' => $file,
		);
		$result = $aiProvider->sendFile($opts);
		
		if ($result['error']) {
			WaicFrame::_()->pushError($result['msg']);
			return false;
		}
		if (empty($result['file_id'])) {
			WaicFrame::_()->pushError(esc_html__('Not get FILE ID from AI', 'ai-copilot-content-generator'));
			return false;
		}
		$fileId = $result['file_id'];
		$this->updateById(array('file_id' => $fileId), $id);
		
		if (!$aiProvider->setApiOptions($apiOptions)) {
			return false;
		}
		//$result['file_id'] = 'file-Mhz8HNicUqKz9PA8typ3aH';
		$opts = array(
			'training_file' => $result['file_id'],
			'model' => $model['model'],
		);
		$result = $aiProvider->getFineTunes($opts);
		if ($result['error']) {
			WaicFrame::_()->pushError($result['msg']);
			return false;
		}
		if (empty($result['data'])) {
			WaicFrame::_()->pushError(esc_html__('AI return empty job.', 'ai-copilot-content-generator'));
			return false;
		}
		
		$job = $this->parseFineTunesJobData($result['data']);
		if (!empty($job)) {
			$this->updateById($job, $id);
		}
		/*$opts = array();
		$result = $aiProvider->getFineTunes($opts, 'GET');*/

		//$this->updateById(array('status' => 2), $id);
		return true;
	}
	public function parseFineTunesJobData( $job ) {
		$result = array();
		if (isset($job->id)) {
			$result['job_id'] = $job->id;
		}
		if (isset($job->status)) {
			$status = $job->status;
			if ('succeeded' == $status) {
				$result['status'] = 3;
			} else if ('failed' == $status || 'cancelled' == $status) {
				$result['status'] = 7;
			}
		}
		if (isset($job->fine_tuned_model) && !is_null($job->fine_tuned_model)) {
			$result['obj_key'] = $job->fine_tuned_model;
			$result['status'] = 3;
		} else if (empty($result['status'])) {
			$result['status'] = 2;
		}
		if (7 == $result['status']) {
			if (isset($job->error) && isset($job->error->message)) {
				$result['message'] = $job->error->message;
			}
		}
		if (isset($job->trained_tokens)) {
			$result['cnt'] = (int) $job->trained_tokens;
		}
		return $result;
	}
	public function checkRunningFineTunes() {
		$models = $this->setWhere(array('status' => 2, 'obj_type' => 0))->getFromTbl();
		if (empty($models)) {
			return true;
		}
		$apiOptions = array('engine' => 'open-ai');
		$aiProvider = WaicFrame::_()->getModule('workspace')->getModel('aiprovider')->getInstance($apiOptions);
		if (!$aiProvider) {
			return false;
		}
		$aiProvider->init();
		if (!$aiProvider->setApiOptions($apiOptions)) {
			return false;
		}
		$aiProvider->setFeature('training');
		//$aiProvider->setSaveError(false);
			
		foreach ($models as $model) {
			$id = $model['id'];
			if (empty($model['job_id'])) {
				$this->updateById(array('status' => 9), $id);
				continue;
			}
			$result = $aiProvider->getFineTunes(array(), 'GET', $model['job_id']);
			if ($result['error']) {
				$this->updateById(array('status' => 7, 'message' => $result['msg']), $id);
				continue;
			}
			if (!empty($result['data'])) {
				$job = $this->parseFineTunesJobData($result['data']);
				if (!empty($job)) {
					$this->updateById($job, $id);
				}
			}
		}
		return true;
	}
	public function deleteModels( $ids ) {
		if (!is_array($ids)) {
			return true;
		}
		$relModel = $this->getModule()->getModel('relations');
		$chunkModel = $this->getModule()->getModel('emchunks');
		
		foreach ($ids as $id) {
			$id = (int) $id;
			
			$model = $this->getById($id);
			if (empty($model)) {
				continue;
			}
			$del = ( 1 == $model['obj_type'] ? $chunkModel->clearData($id) : true );

			if ($del && $relModel->clearData($id)) {
				$this->delete(array('id' => $id));
			}
		}
		return true;
	}
	public function updateModel( $id, $params = array() ) {
		$id = (int) $id;
		$params['updated'] = WaicUtils::getTimestampDB();

		$this->updateById($params, $id);
		
		return $id;
	}
	public function createEmbedding( $id, $params ) {
		$id = (int) $id;
		$title = sanitize_text_field(WaicUtils::getArrayValue($params, 'em_title'));
		if (empty($title)) {
			$title = 'Model ' . gmdate('Y-m-d-h-i-s');
		}
		unset($params['em_title']);
		$columns = array(
			'author' => get_current_user_id(),
			'obj_type' => 1,
			'title' => $title,
			'engine' => 'open-ai',
			'model' => WaicUtils::getArrayValue($params, 'model'),
			'params' => WaicUtils::jsonEncode($params, true),
			'status' => 0,
			'message' => '',
			'vector' => WaicUtils::getArrayValue($params, 'vector'),
		);

		if (empty($id)) {
			$id = $this->insert($columns);
		} else {
			$columns['updated'] = WaicUtils::getTimestampDB();
			$this->updateById($columns, $id);
		}
		if (!empty($id)) {
			$datasets = WaicUtils::getArrayValue($params, 'datasets', array(), 2);
			$this->getModule()->getModel('relations')->saveData($id, $datasets);
		}

		return $id;
	}
	
	public function prepareGeneration( $task ) {
		$mode = WaicUtils::getArrayValue($task, 'mode');
		//$model = $this->getModel($mode);
		if ('embedding' == $mode) {
			$emId = $task['obj_id'];
			$embed = $this->getModel($emId);
			if ($embed) {
				$cnt = $this->getModule()->getModel('embeddings')->prepareGeneration($embed);
				$this->updateModel($emId, array('cnt' => $cnt, 'status' => 2));
				return array('cnt' => $cnt, 'steps' => $cnt * 2);
			} else {
				WaicFrame::_()->pushError(esc_html__('Embedding model not found', 'ai-copilot-content-generator'));
			}
		} else if ('dataset' == $mode) {
			$dsId = $task['obj_id'];
			$model = $this->getModule()->getModel('datasets');
			$dataset = $model->getDataset($dsId);
			if ($dataset) {
				$cnt = $model->prepareGeneration($dataset);
				return array('cnt' => $cnt, 'steps' => $cnt);
			} else {
				WaicFrame::_()->pushError(esc_html__('Dataset data not found', 'ai-copilot-content-generator'));
			}
		}
		return false;
	}
	public function getTrainIdFromTask( $taskId ) {
		$taskId = (int) $taskId;
		$task = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTask($taskId);
		$mode = '';
		$id = 0;
		if ($task) {
			$mode = WaicUtils::getArrayValue($task, 'mode');
			$id = WaicUtils::getArrayValue($task, 'obj_id', 0, 1);
		}
		return array('mode' => $mode, 'id' => $id);
	}
		
	public function clearEtaps( $taskId, $ids = false, $withContent = true ) {
		if (!$withContent) {
			return true;
		}
		$train = $this->getTrainIdFromTask($taskId);
		$mode = $train['mode'];
		
		if ('embedding' == $mode) {
			//$emId = (int) $train['obj_id'];
			$this->deleteModels(array('id' => $train['id']));
		} else if ('dataset' == $mode) {
			$this->getModule()->getModel('datasets')->deleteDatasets(array('id' => $train['id']), false);
		}
		return true;
	}
	public function getAllCountSteps( $taskId ) {
		$train = $this->getTrainIdFromTask($taskId);
		$mode = $train['mode'];
		$all = false;
		if ('embedding' == $mode) {
			$all = WaicDb::get('SELECT sum(step) as step, sum(steps) as steps, count(*) as cnt FROM `@__em_chunks` WHERE em_id=' . $train['id'], 'row');
		} else if ('dataset' == $mode) {
			$all = WaicDb::get('SELECT sum(IF(status IN(3,4),1,0)) as step, count(*) as steps, count(*) as cnt FROM `@__ds_posts` WHERE ds_id=' . $train['id'], 'row');
		}
		return $all ? $all : array('step' => 0, 'steps' => 0, 'cnt' => 0);
	}
	public function getEtapForGeneration( $taskId ) {
		$etap = $this->setWhere(array('task_id' => $taskId, 'flag' => 0))->addWhere('status IN (0,1,2,7,8)')
			->setSortOrder('id')->setLimit(1)->getFromTbl(array('return' => 'row'));

		return $etap ? $etap : false;
	}
	public function doGeneration( $task, $aiProvider ) {
		$taskId = $task['id'];
		$train = $this->getTrainIdFromTask($taskId);
		$mode = $train['mode'];
		
		$params = array();
		if ('embedding' == $mode) {
			$emId = $train['id'];
			$embed = $this->getModel($emId);
			if (empty($embed)) {
				return $params;
			}
			$aiProvider = $this->getModule()->getModel('embeddings')->getEmbedAiProvider($embed);
			if (!$aiProvider) {
				return $params;
			}

			$params = $this->getModule()->getModel('emchunks')->doTrainEmbedding($taskId, $embed, $aiProvider);
			if ($params && !empty($params['status']) && 4 == $params['status']) {
				$columns = array (
					'updated' => WaicUtils::getTimestampDB(),
					'status' => 3,
				);
				$this->updateById($columns, $emId);
			}
		} else if ('dataset' == $mode) {
			//$model = $this->getModule()->getModel('datasets');
			
			$dsId = $train['id'];
			//$datasetModel = $this->getModule()->getModel('datasets');
			$dataset = $this->getModule()->getModel('datasets')->getDataset($dsId);
			if (empty($dataset)) {
				return $params;
			}
			/*$aiProvider = $this->getModule()->getModel('embeddings')->getEmbedAiProvider($embed);
			if (!$aiProvider) {
				return $params;
			}*/

			$params = $this->getModule()->getModel('dsposts')->doTrainDataset($taskId, $dataset, $aiProvider);
			/*if ($params && !empty($params['status']) && 4 == $params['status']) {
				$columns = array (
					'updated' => WaicUtils::getTimestampDB(),
					'status' => 3,
				);
				$datasetModel->updateById($columns, $dsId);
			}*/
		}
		
		return $params;
	}
	public function publishResults($taskId, $publish ) {
		$train = $this->getTrainIdFromTask($taskId);
		$mode = $train['mode'];

		if ('dataset' == $mode) {
			$dsId = $train['id'];
			return $this->getModule()->getModel('dsposts')->publishData($dsId);
		}
		return true;
	}
	public function isAllPublished( $taskId ) {
		$train = $this->getTrainIdFromTask($taskId);
		$mode = $train['mode'];

		if ('dataset' == $mode) {
			$dsId = $train['id'];
			$dataset = $this->getModule()->getModel('datasets')->getDataset($dsId);
			if ($dataset && 3 == $dataset['status']) {
				return true;
			}
		}
		return false;
	}
	
	public function searchPostsList( $params ) {
		$postType = WaicUtils::getArrayValue($params, 'post_type');
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);
		
		$isPage = ( 'page' == $postType );

		$order = WaicUtils::getArrayValue($params, 'order', array(), 2);
		$orderBy = 0;
		$sortOrder = 'DESC';
		if ($isPage) {
			$orders = array('ID', 'title', 'author', 'date');
		} else {
			$orders = array('ID', 'title', 'ID', 'ID', 'author', 'date');
		}
		if (isset($order[0])) {
			$orderBy = $orders[WaicUtils::getArrayValue($order[0], 'column', $orderBy, 1)];
			$sortOrder = WaicUtils::getArrayValue($order[0], 'dir', $sortOrder);
		}
		
		switch ($postType) {
			case 'post':
				$catTaxonomy = 'category';
				$tagTaxonomy = 'post_tag';
				break;
			case 'product':
				$catTaxonomy = 'product_cat';
				$tagTaxonomy = 'product_tag';
				break;
			default:
				$catTaxonomy = '';
				$tagTaxonomy = '';
				break;
		}

		// Get total pages count for current request
		$args = array(
			'post_type' => $postType,
			'post_status' => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page' => $length,
			'offset' => $start,
			'tax_query' => array(),
		);
		$title = WaicUtils::getArrayValue($params, 'filter_title');
		if (!empty($title)) {
			$args['waic_post_title'] = $title;
			add_filter('posts_where', array($this, 'addSearchByTitle'), 10, 2 );
		}
		$categories = WaicUtils::getArrayValue($params, 'filter_categories', array(), 2);
		if (!empty($categories)) {
			$args['tax_query'][] = array(
				'taxonomy' => $catTaxonomy,
				'field' => 'term_id',
				'terms' => $categories,
				'operator' => 'IN',
				'include_children' => false,
			);
		}
		$tags = WaicUtils::getArrayValue($params, 'filter_tags', array(), 2);
		if (!empty($tags)) {
			$args['tax_query'][] = array(
				'taxonomy' => $tagTaxonomy,
				'field' => 'term_id',
				'terms' => $tags,
				'operator' => 'IN',
				'include_children' => false,
			);
		}
		if (!empty($args['tax_query'])) {
			$args['tax_query']['relation'] = 'AND'; 
		}
		$args['orderby'] = array($orderBy => $sortOrder);
		if ('ID' != $orderBy) {
			$args['orderby']['ID'] = 'ASC';
		}

		//category__in
		$result = new WP_Query($args);
		//var_dump($result);
		$totalCount = 0;
		$rows = array();
		if ($result->have_posts() ) {
			$totalCount = $result->found_posts;
			foreach ($result->posts as $post) {
				$id = $post->ID;
				$authorId = $post->post_author;
				
				$row = array(
					'<input type="checkbox" class="waicCheckOne" data-id="' . $id . '">',
					'<a href="' . esc_url(get_post_permalink($id)) . '" target="_blank" class="waic-post-link">' . esc_html($post->post_title) . '</a>',
				);
				if (!$isPage) {
					$row[] = WaicUtils::getTaxonomyTermsList($id, $catTaxonomy);
					$row[] = WaicUtils::getTaxonomyTermsList($id, $tagTaxonomy);
				}
				$row[] = get_the_author_meta( 'display_name' , $authorId );
				$row[] = esc_html($post->post_date);

				$rows[] = $row;
			}
		}
		wp_reset_query();
		
		return array(
			'data' => $rows,
			'total' => $totalCount,
		);
	}

	public function addSearchByTitle( $where, $wp_query ) {
		global $wpdb;
		if (!empty($wp_query->get( 'waic_post_title' ))) {
			$where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'%' . esc_sql( $wpdb->esc_like( $wp_query->get( 'waic_post_title' ) ) ) . '%\'';
		}
		return $where;
	}
}
