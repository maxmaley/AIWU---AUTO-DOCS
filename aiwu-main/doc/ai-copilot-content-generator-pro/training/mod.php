<?php
class WaicTraining extends WaicModule {
	public $ftModels = null;
	
	public function init() {
		WaicDispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
		WaicDispatcher::addFilter('getOptionsVariations', array($this, 'addFineTunedModels'));
		WaicDispatcher::addFilter('addTaskColumns_training', array($this, 'addTaskColumns'), 10, 3);
		WaicDispatcher::addFilter('getEmbeddingsList', array($this, 'getEmbeddingsList'), 10);
		WaicDispatcher::addFilter('addEmbeddingText', array($this, 'addEmbeddingText'), 10, 3);
	}
	
	public function addAdminTab( $tabs ) {
		$tabs['training-ds'] = array(
			'label'      => esc_html__( 'AI Training: Dataset', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showDatasetCreate' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		$tabs['training-ft'] = array(
			'label'      => esc_html__( 'AI Training: Fine-Tuned Model', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showModelCreate' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		$tabs['training-em'] = array(
			'label'      => esc_html__( 'AI Training: Embedding', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showEmbeddingCreate' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		$tabs['training-models'] = array(
			'label'      => esc_html__( 'AI Training: Fine-Tuned Models', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showModelsTabContent' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		$tabs['training-embeds'] = array(
			'label'      => esc_html__( 'AI Training: Embeddings', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showEmbeddingsTabContent' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		return $tabs;
	}
	
	public function showTrainingTabContent( $taskId = 0 ) {
		$taskId = empty($taskId) ? WaicReq::getVar('task_id') : $taskId;
		if (!empty($taskId)) {
			$task = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTask($taskId);
			$mode = WaicUtils::getArrayValue($task, 'mode');
			if ('embedding' == $mode) {
				$emId = WaicUtils::getArrayValue($task, 'obj_id', 0, 1);
				if (!empty($emId)) {
					if (WaicReq::getVar('show_settings') == 1) {
						return $this->showEmbeddingCreate(array(), $emId);
					} else {
						return $this->showEmbeddingResults($task);
					}
				}
			} else if ('dataset' == $mode) {
				$dsId = WaicUtils::getArrayValue($task, 'obj_id', 0, 1);
				if (!empty($dsId)) {
					return $this->showDSContentResults($task);
				}
			}
		}
		
		return $this->getView()->showTrainingTabContent();
	}
	public function showDSContentResults( $task ) {
		return $this->getView()->showDSContentResults($task);
	}
	public function showEmbeddingResults( $task ) {
		return $this->getView()->showEmbeddingResults($task);
	}
	public function showDatasetCreate() {
		$id = WaicReq::getVar('id');
		$title = __( 'Dataset name', 'ai-copilot-content-generator' );
		$dataset = false;
		if (!empty($id)) {
			$dataset = $this->getModel('datasets')->getDataset($id);
			if ($dataset && !empty($dataset['id'])) {
				if (WaicUtils::getArrayValue($dataset, 'status') == 3) {
					WaicFrame::_()->getModule('adminmenu')->setLastBread(WaicUtils::getArrayValue($dataset, 'title', $title));
					return $this->getView()->showDatasetEdit($dataset);
				} else {
					$taskId = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTaskByParams(array('obj_id' => $id), 'id');
					return $this->showTrainingTabContent($taskId);
				}
			}
		}
		
		WaicFrame::_()->getModule('adminmenu')->setLastBread($title);
		return $this->getView()->showDatasetCreate();
	}
	public function showModelCreate( $datasets = array() ) {
		$id = WaicReq::getVar('id');
		$title = __( 'Model name', 'ai-copilot-content-generator' );
		$model = false;
		if (!empty($id)) {
			$model = $this->getModel()->getModel($id);
			if ($model && !empty($model['id'])) {
				WaicFrame::_()->getModule('adminmenu')->setLastBread(WaicUtils::getArrayValue($model, 'title', $title));
				return $this->getView()->showModelCreate($model);
			}
		}
		$dsids = WaicReq::getVar('dsids');
		$datasets = empty($dsids) ? array() : explode(',', $dsids);
		WaicFrame::_()->getModule('adminmenu')->setLastBread($title);
		return $this->getView()->showModelCreate( array(), $datasets);
	}
	public function showEmbeddingCreate( $datasets = array(), $id = 0 ) {
		$id = empty($id) ? WaicReq::getVar('id') : $id;
		$title = __( 'Embedding name', 'ai-copilot-content-generator' );
		$model = false;
		if (!empty($id)) {
			$model = $this->getModel()->getModel($id);
			if ($model && !empty($model['id'])) {
				WaicFrame::_()->getModule('adminmenu')->setLastBread(WaicUtils::getArrayValue($model, 'title', $title));
				return $this->getView()->showEmbeddingCreate($model);
			}
		}
		$dsids = WaicReq::getVar('dsids');
		$datasets = empty($dsids) ? array() : explode(',', $dsids);
		WaicFrame::_()->getModule('adminmenu')->setLastBread($title);
		return $this->getView()->showEmbeddingCreate( array(), $datasets);
	}
	public function getTrainingTabsList( $current = '' ) {
		$tabs = array(
			'datasets' => array(
				'class' => '',
				'pro' => false,
				'label' => __('Datasets', 'ai-copilot-content-generator'),
			),
			'models' => array(
				'class' => '',
				'pro' => false,
				'label' => __('Fine-Tuned Models', 'ai-copilot-content-generator'),
			),
			'embeds' => array(
				'class' => '',
				'pro' => false,
				'label' => __('Embeddings', 'ai-copilot-content-generator'),
			),
		);

		if (empty($current) || !isset($tabs[$current])) {
			reset($tabs);
			$current = key($tabs);
		}
		$tabs[$current]['class'] .= ' current';
		
		return $tabs;
	}
	public function getTrainingUrl( $key = '', $id = 0, $content = '' ) {
		static $mainUrl;
		if (empty($mainUrl)) {
			$mainUrl = WaicFrame::_()->getModule('adminmenu')->getMainLink();
		}
		return $mainUrl . '&tab=' . $this->getCode() . ( empty($key) ? '' : '-' . $key ) . ( empty($id) ? '' : '&id=' . $id ) . ( empty($content) ? '' : '&content=' . $content );
	}
	public function supportedFormats() {
		return array('txt' => 'txt', 'csv' => 'csv', 'json' => 'json');
	}
	public function addFineTunedModels( $vars ) {
		if (isset($vars['api']['model']['open-ai'])) {
			$ftModels = $this->getFineTunedModels();
			if (!empty($ftModels)) {
				$vars['api']['model']['open-ai'] = array_merge($vars['api']['model']['open-ai'], $ftModels);
			}
		}
		return $vars;
	}
	public function getFineTunedModels() {
		if (is_null($this->ftModels)) {
			$all = $this->getModel()->getModelsList(0, 3, true);
			$this->ftModels = ( empty($all[0]) ? array() : $all[0] );
		}
		return $this->ftModels; 
	}
	public function addTaskColumns( $columns, $params, $taskId ) {
		$columns['obj_id'] = WaicUtils::getArrayValue($params, 'obj_id');
		$columns['mode'] = WaicUtils::getArrayValue($params, 'mode');
		return $columns;
	}
	public function getEmbeddingsList() {
		$list = $this->getModel()->getModelsList(1, 3);
		return empty($list[1]) ? array() : $list[1];
	}
	public function addEmbeddingText( $result, $emId, $txt ) {
		$embed = $this->getModel()->getModel($emId);
		if (!empty($embed) && 3 == $embed['status']) {
			$embedText = $this->getModel('embeddings')->searchEmbedding($embed, $txt);
			if (!empty($embedText)) {
				$result = PHP_EOL . '- Embeddings. Use the following relevant context retrieved from an external database: ' . $embedText;
			}
		}
		return $result;
	}
}
