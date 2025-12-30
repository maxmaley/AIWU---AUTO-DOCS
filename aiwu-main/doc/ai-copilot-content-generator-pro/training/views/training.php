<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//require_once WAIC_LIB_DIR . 'tokinizer/tokinizer.php';
//require_once WAIC_HELPERS_DIR . 'tokinizerFactory.php';
//require_once WAIC_LIB_DIR . 'tokinizer/src/Encoding.php';

//use AIWUTokens\BpeTokeniser\WaicTokinizerFactory;
//use Rajentrivedi\TokenizerX\TokenizerX;
class WaicTrainingView extends WaicView {

	public function showTrainingTabContent( $id = 0, $task = array(), $showSettings = false ) {
		$frame = WaicFrame::_();
		$assets = WaicAssets::_();
		$assets->loadCoreJs();
		$assets->loadDataTables(array('buttons', 'responsive'));
		$assets->loadAdminEndCss();

		$path = $this->getModule()->getModPath() . 'assets/';
		
		$frame->addScript('waic-training', $path . 'js/admin.training.js');
		$module = $frame->getModule('training');

		$lang = array(
			'emptyTableDS' => esc_html__('Datasets not found', 'ai-copilot-content-generator'),
			'emptyTableSearchDS' => esc_html__('Datasets not found', 'ai-copilot-content-generator'),
			'emptyTableFT' => esc_html__('Fine-Tuned models not found', 'ai-copilot-content-generator'),
			'emptyTableSearchFT' => esc_html__('Fine-Tuned models not found', 'ai-copilot-content-generator'),
			'emptyTableEm' => esc_html__('Embeddings not found', 'ai-copilot-content-generator'),
			'emptyTableSearchEm' => esc_html__('Embeddings not found', 'ai-copilot-content-generator'),
			'pageNext' => esc_html__('Next', 'ai-copilot-content-generator'),
			'pagePrev' => esc_html__('Prev', 'ai-copilot-content-generator'),
			'lengthMenu' => esc_html__('per page', 'ai-copilot-content-generator'),
			'add-btn' => esc_html__('Add', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
			'pageAll' => esc_html__('All', 'ai-copilot-content-generator'),
			'btn-delete' => esc_html__('Delete', 'ai-copilot-content-generator'),
			'btn-ft' => esc_html__('Fine-tune', 'ai-copilot-content-generator'),
			'btn-embed' => esc_html__('Embed', 'ai-copilot-content-generator'),
			'btn-create' => esc_html__('Create new', 'ai-copilot-content-generator'),
			'confirm-delete-ds' => esc_html__('Are you sure you want to delete all these datasets?', 'ai-copilot-content-generator'),
			'confirm-delete-ft' => esc_html__('Are you sure you want to delete all these Fine-Tuned Models?', 'ai-copilot-content-generator'),
			'alert-create-ft' => esc_html__('Only Prompt → Completion datasets can be used to train the Fine-Tuned Models.', 'ai-copilot-content-generator'),
			'confirm-delete-em' => esc_html__('Are you sure you want to delete all these Embeddings?', 'ai-copilot-content-generator'),
			'alert-create-ft' => esc_html__('Only Raw Text datasets can be used to train the Embeddings.', 'ai-copilot-content-generator'),
		
		);

		$this->assign('lang', WaicDispatcher::applyFilters('addLangPostsCreate', $lang));
		$this->assign('tabs', $module->getTrainingTabsList(WaicReq::getVar('content')));

		return parent::getContent('adminTraining');
	}
	public function showDatasetCreate( $dataset = array() ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();

		$assets->loadChosenSelects();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		
		$frame->addScript('waic-datasets', $path . 'js/admin.datasets.js');
		$assets->loadDataTables(array('responsive'));
		$frame->addStyle('waic-datasets', $path . 'css/admin.training.css');
		
		$isNew = empty($dataset);
		$id = $isNew ? 0 : $dataset['id'];
		$settings = $isNew ? array() : $dataset['params'];
		
		$lang = array(
			'emptyTable' => esc_html__('Data not found', 'ai-copilot-content-generator'),
			'emptyTableSearch' => esc_html__('Data not found', 'ai-copilot-content-generator'),
			'pageNext' => esc_html__('Next', 'ai-copilot-content-generator'),
			'pagePrev' => esc_html__('Prev', 'ai-copilot-content-generator'),
			'lengthMenu' => esc_html__('per page', 'ai-copilot-content-generator'),
			'add-btn' => esc_html__('Add', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
			'pageAll' => esc_html__('All', 'ai-copilot-content-generator'),
		);
		$model = $this->getModule()->getModel('datasets');
		
		$this->assign('lang', $lang);
		$this->assign('ds_id', $id);
		$this->assign('settings', $settings);
		$this->assign('sources', $model->getSources());
		$this->assign('formats', $model->getFormats());
		$this->assign('post_fields', $model->getPostFields());
		$this->assign('product_fields', $model->getProductFields());
		$this->assign('content_types', $model->getContentTypes());
		$this->assign('separators', $model->getSeparators());
		$this->assign('ds_title', WaicUtils::getArrayValue($dataset, 'title'));
		$this->assign('read_only', false);
		return parent::getContent('adminDatasetCreate');
	}
	public function showDatasetEdit( $dataset ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();

		$assets->loadChosenSelects();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		
		$frame->addScript('waic-datasets', $path . 'js/admin.datasets.js');
		$assets->loadDataTables(array('responsive'));
		
		$isNew = empty($dataset);
		$id = $isNew ? 0 : $dataset['id'];
		$settings = $isNew ? array() : $dataset['params'];
		
		$lang = array(
			'emptyTable' => esc_html__('Data not found', 'ai-copilot-content-generator'),
			'emptyTableSearch' => esc_html__('Data not found', 'ai-copilot-content-generator'),
			'pageNext' => esc_html__('Next', 'ai-copilot-content-generator'),
			'pagePrev' => esc_html__('Prev', 'ai-copilot-content-generator'),
			'lengthMenu' => esc_html__('per page', 'ai-copilot-content-generator'),
			'add-btn' => esc_html__('Add', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
			'pageAll' => esc_html__('All', 'ai-copilot-content-generator'),
		);
		$module = $this->getModule();
		$model = $module->getModel('datasets');
		
		$this->assign('lang', $lang);
		$this->assign('ds_id', $id);

		$this->assign('dataset', $dataset);
		$this->assign('data', $module->getModel('dsdata')->getData($id));
		$this->assign('formats', $model->getFormats());
		$this->assign('ds_title', WaicUtils::getArrayValue($dataset, 'title'));
		$this->assign('read_only', false);
		return parent::getContent('adminDatasetEdit');
	}
	public function showModelCreate( $model = array(), $ftDatasets = array() ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();

		$assets->loadChosenSelects();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		
		$frame->addScript('waic-models', $path . 'js/admin.models.js');
		//$assets->loadDataTables(array('responsive'));
		$frame->addStyle('waic-training', $path . 'css/admin.training.css');
		
		$isNew = empty($model);
		$id = $isNew ? 0 : $model['id'];
		
		$lang = array(
			'add-btn' => esc_html__('Add', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
		);
		$this->assign('lang', $lang);
		$this->assign('tr_id', $id);
		$this->assign('model', $model);
		//$this->assign('settings', $settings);
		$this->assign('base_models', $this->getModel('training')->getBaseModels());
		$this->assign('datasets', $this->getModel('datasets')->getDatasetsList(1, 3));
		$this->assign('ft_datasets', $isNew ? $ftDatasets : $this->getModel('relations')->getDatasetsIds($id));
		$this->assign('read_only', false);
		return parent::getContent('adminModelCreate');
	}
	public function showEmbeddingCreate( $embed = array(), $emDatasets = array() ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();

		$assets->loadChosenSelects();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		$frame->addScript('waic-embeds', $path . 'js/admin.embeds.js');
		$frame->addStyle('waic-training', $path . 'css/admin.training.css');
		
		$isNew = empty($embed);
		$id = $isNew ? 0 : $embed['id'];
		
		if (!$isNew) {
			$workspace = $frame->getModule('workspace');
			$taskId = $workspace->getModel('tasks')->getTaskByParams(array('obj_id' => $id), 'id');
			if (!empty($taskId)) {
				$this->assign('task_link', $workspace->getTaskUrl($taskId, 'training'));
			}
		}
		
		$lang = array(
			'add-btn' => esc_html__('Add', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
		);
		$emModel = $this->getModel('embeddings');
		$this->assign('lang', $lang);
		$this->assign('tr_id', $id);
		$this->assign('embed', $embed);
		//$this->assign('settings', $settings);
		$this->assign('base_models', $emModel->getEmbedModels());
		$this->assign('vectors', $emModel->getDbVectors());
		$this->assign('datasets', $this->getModel('datasets')->getDatasetsList(0, 3));
		$this->assign('em_datasets', $isNew ? $emDatasets : $this->getModel('relations')->getDatasetsIds($id));
		$this->assign('read_only', !$isNew);

		return parent::getContent('adminEmbedCreate');
	}
	public function showEmbeddingResults( $task ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		$postsModule = $frame->getModule('postscreate');
		$postsPath = $postsModule->getModPath() . 'assets/';
		
		//$fieldsModel = $frame->getModule('postsfields')->getModel();
		
		$frame->addScript('waic-embed-result', $postsPath . 'js/admin.postsresults.js');
		$assets->loadDataTables(array('responsive'));
		WaicFrame::_()->addScript('waic-embed-results-bulk', $postsPath . 'js/admin.postsresults.bulk.js');

		$taskModel = $frame->getModule('workspace')->getModel('tasks');
		$statuses = $taskModel->getStatuses();
		$taskId = $task['id'];
		
		$lang = array(
			'stop' => esc_html__('Stop', 'ai-copilot-content-generator'),
			'start' => esc_html__('Start', 'ai-copilot-content-generator'),
			'save-btn' => esc_html__('Save', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
			'confirm-back' => esc_html__('This action will stop the ebmedding training, but allow you to edit the generation parameters. Are you sure this is what you want?', 'ai-copilot-content-generator'),
		);
			
		$this->assign('lang', WaicDispatcher::applyFilters('addLangPostsResults', $lang));
		$this->assign('is_pro', 1);
		$params = WaicUtils::getArrayValue($task, 'params', array(), 2);

		$this->assign('task', $task);
		$this->assign('task_id', $taskId);
		$this->assign('running_task', $frame->getModule('workspace')->getModel()->getRunningTask());
		$this->assign('statuses', $statuses);
		$this->assign('actions', $taskModel->getTaskActions($taskId, $task['status']));
		$this->assign('loading_text', esc_html__('Loading...', 'ai-copilot-content-generator'));
		$this->assign('error_text', esc_html__('Error', 'ai-copilot-content-generator'));

		return parent::getContent('adminEmbeddingResults');
	}
	public function getTableResults( $task, $chunkId = 0 ) {

		$module = $this->getModule();
		$taskId = $task['id'];
		
		$train = $module->getModel()->getTrainIdFromTask($taskId);
		$mode = $train['mode'];
		if ('embedding' == $mode) {
			$chunk = $module->getModel('emchunks')->getChunk($chunkId);
		} else if ('dataset' == $mode) {
			$chunk = $module->getModel('dsposts')->getPost($chunkId);
		} else {
			$chunk = array();
		}
		$status = empty($chunk['status']) ? 0 : $chunk['status'];
		
		$chunk['can_publish'] = 0;
		$chunk['can_update'] = 0;

		$this->assign('is_pro', 1);
		$this->assign('task', $task);

		$this->assign('loading_text', esc_html__('Loading...', 'ai-copilot-content-generator'));
		$this->assign('error_text', esc_html__('Error', 'ai-copilot-content-generator'));

		if ('embedding' == $mode) {
			$this->assign('chunk', $chunk);
			return parent::getContent('adminEmbeddingResultsChunk');
		} else if ('dataset' == $mode) {
			$this->assign('post', $chunk);
			return parent::getContent('adminDSContentResultsPost');
		} else {
			return 'ERROR';
		}
	}
	
	public function showDSContentResults( $task ) {
		$assets = WaicAssets::_();
		$frame = WaicFrame::_();
		
		$path = $this->getModule()->getModPath() . 'assets/';
		$postsModule = $frame->getModule('postscreate');
		$postsPath = $postsModule->getModPath() . 'assets/';
		
		$frame->addScript('waic-embed-result', $postsPath . 'js/admin.postsresults.js');
		$assets->loadDataTables(array('responsive'));
		WaicFrame::_()->addScript('waic-embed-results-bulk', $postsPath . 'js/admin.postsresults.bulk.js');

		$taskModel = $frame->getModule('workspace')->getModel('tasks');
		$statuses = $taskModel->getStatuses();
		$taskId = $task['id'];
		
		$lang = array(
			'stop' => esc_html__('Stop', 'ai-copilot-content-generator'),
			'start' => esc_html__('Start', 'ai-copilot-content-generator'),
			'save-btn' => esc_html__('Save', 'ai-copilot-content-generator'),
			'cancel-btn' => esc_html__('Cancel', 'ai-copilot-content-generator'),
			'confirm-back' => esc_html__('This action will stop the dataset training, but allow you to edit the generation parameters. Are you sure this is what you want?', 'ai-copilot-content-generator'),
		);
			
		$this->assign('lang', WaicDispatcher::applyFilters('addLangPostsResults', $lang));
		$this->assign('is_pro', 1);
		$params = WaicUtils::getArrayValue($task, 'params', array(), 2);

		$this->assign('task', $task);
		$this->assign('task_id', $taskId);
		$this->assign('running_task', $frame->getModule('workspace')->getModel()->getRunningTask());
		$this->assign('statuses', $statuses);
		$this->assign('actions', $taskModel->getTaskActions($taskId, $task['status']));
		$this->assign('loading_text', esc_html__('Loading...', 'ai-copilot-content-generator'));
		$this->assign('error_text', esc_html__('Error', 'ai-copilot-content-generator'));

		return parent::getContent('adminDSContentResults');
	}
}
