<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicTrainingController extends WaicController {

	protected $_code = 'training';

	public function getNoncedMethods() {
		return array('getDatasetsList', 'saveDataset', 'editDatasetName', 'uploadFile', 'parseFile', 'getModelsList', 'editModelName', 'createModel', 'deleteModels', 'getEmbedsList', 'editEmbedName', 'testEmbedConnection', 'getEmbedResultsBulk', 'searchPostsList', 'getDatasetResultsBulk',);
	}
	public function getDatasetsList() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$result = $this->getModel('datasets')->getDatasetsPage($params);
		
		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function getModelsList() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$result = $this->getModel()->getModelsPage($params);
		
		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function getEmbedsList() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$result = $this->getModel()->getModelsPage($params, 1);
		
		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function saveDataset() {
		$res = new WaicResponse();
		$params = WaicReq::getVar('params', 'post');
		$id = WaicReq::getVar('ds_id', 'post');
		$model = $this->getModel('datasets');
		$error = false;
		$url = $this->getModule()->getTrainingUrl('', '', 'datasets');
		if (empty($id)) {
			$err = '';
			if (!$model->controlParameters($params, $err)) {
				$res->pushError($err);
				$error = true;
			} else {
				$params = $model->convertParameters($params);
				$isContent = WaicUtils::getArrayValue($params, 'source', 0, 1) == 2;

				$id = $model->createDataset($params, ( $isContent ? 0 : 3 ));
				if ($id) {
					if ($isContent) {
						$workspace = WaicFrame::_()->getModule('workspace');
						$params['obj_id'] = $id;
						$params['mode'] = 'dataset';
						$params['task_title'] = 'Train Dataset (id=' . $id . ')';
						$taskId = $workspace->getModel('tasks')->saveTask($this->_code, 0, $params);
						if (empty($taskId) || !$workspace->getModel()->startGeneration($taskId)) {
							$res->pushError(WaicFrame::_()->getErrors());
						} else {
							$url = $workspace->getTaskUrl($taskId, 'training');
						}
					} else {
						$url = $this->getModule()->getTrainingUrl('ds', $id);
					}
				} else {
					$res->pushError(WaicFrame::_()->getErrors());
					$error = true;
				}
			}
		} else {
			$params = $model->convertParameters($params);
			$id = $model->saveDataset($id, $params);
		}
		/*if (!$id) {
			$error = false;
			if (empty($id)) {
				$res->pushError(WaicFrame::_()->getErrors());
				$error = true;
			} else if (WaicReq::getVar('typ', 'post') == 'start') {
				if (!$workspace->getModel()->startGeneration($id)) {
					$res->pushError(WaicFrame::_()->getErrors());
					$error = true;
				}
			}
		}*/
		if (!$error) {
			$res->addData('redirect', $url);
		}
		return $res->ajaxExec();
	}
	public function editDatasetName() {
		$res = new WaicResponse();
		$id = WaicReq::getVar('ds_id', 'post');
		$title = $this->getModel('datasets')->updateTitle($id, WaicReq::getVar('new_name', 'post'));
		if ($title) {
			$res->addData('title', $title);
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}

		return $res->ajaxExec();
	} 
	public function editModelName() {
		$res = new WaicResponse();
		$id = WaicReq::getVar('ft_id', 'post');
		$title = $this->getModel()->updateTitle($id, WaicReq::getVar('new_name', 'post'));
		if ($title) {
			$res->addData('title', $title);
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}

		return $res->ajaxExec();
	} 
	public function editEmbedName() {
		$res = new WaicResponse();
		$id = WaicReq::getVar('em_id', 'post');
		$title = $this->getModel()->updateTitle($id, WaicReq::getVar('new_name', 'post'));
		if ($title) {
			$res->addData('title', $title);
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}

		return $res->ajaxExec();
	} 
	
	public function uploadFile() {
		$res = new WaicResponse();
		$files = WaicReq::get('files');
		$data = $this->getModel('datasets')->saveFile($files);
		
		if (empty($data) ) {
			$res->pushError(WaicFrame::_()->getErrors());
		} else {
			$res->addData($data);
		} 

		return $res->ajaxExec();
	}
	public function parseFile() {
		$res = new WaicResponse();
		$params = WaicReq::get('post');
		$data = $this->getModel('datasets')->parseFile($params);
		
		if (empty($data) ) {
			$res->pushError(WaicFrame::_()->getErrors());
		} else {
			$res->addData($data);
		} 

		return $res->ajaxExec();
	}
	public function deleteDatasets() {
		$res = new WaicResponse();
		$ids = WaicReq::getVar('ids', 'post');
		if ($this->getModel('datasets')->deleteDatasets($ids)) {
			$res->addMessage(esc_html__('Done', 'ai-copilot-content-generator'));
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}

		return $res->ajaxExec();
	}
	public function deleteModels() {
		$res = new WaicResponse();
		$ids = WaicReq::getVar('ids', 'post');
		if ($this->getModel()->deleteModels($ids)) {
			$res->addMessage(esc_html__('Done', 'ai-copilot-content-generator'));
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}

		return $res->ajaxExec();
	}
	public function createModel() {
		$res = new WaicResponse();
		$params = WaicReq::getVar('params', 'post');
		$id = WaicReq::getVar('ft_id', 'post');
		$model = $this->getModel();
		$error = false;
		$err = '';
		$url = $this->getModule()->getTrainingUrl('', '', 'models');
		if (!$model->controlParameters($params, $err)) {
			$res->pushError($err);
			$error = true;
		} else {
			if (!$model->createModel($id, $params)) {
				//$err = WaicFrame::_()->getLastError();
				$res->pushError(WaicFrame::_()->getErrors());
				//$model->createModel($id, $params)
				$error = true;
			}
		}
		if (!$error) {
			$res->addData('redirect', $url);
		}
		return $res->ajaxExec();
	}
	public function testEmbedConnection() {
		$res = new WaicResponse();
		$params = WaicReq::getVar('params', 'post');
		if ($this->getModel('embeddings')->connectToVectorDB($params)) {
			$res->addMessage(esc_html__('Success', 'ai-copilot-content-generator'));
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		
		return $res->ajaxExec();
	}
	public function createEmbed() {
		$res = new WaicResponse();
		$params = WaicReq::getVar('params', 'post');
		$id = WaicReq::getVar('em_id', 'post');
		$model = $this->getModel('embeddings');
		//$url = $this->getModule()->getTrainingUrl('', '', 'models');
		if (!$model->controlParameters($params)) {
			$res->pushError(WaicFrame::_()->getErrors());
		} else {
			$id = $this->getModel('training')->createEmbedding($id, $params);
			if (empty($id)) {
				$res->pushError(WaicFrame::_()->getErrors());
			} else {
				
				$workspace = WaicFrame::_()->getModule('workspace');
				
				$params['obj_id'] = $id;
				$params['mode'] = 'embedding';
				$params['task_title'] = 'Train Embedding (id=' . $id . ')';

				$taskId = $workspace->getModel('tasks')->saveTask($this->_code, 0, $params);
				if (empty($taskId) || !$workspace->getModel()->startGeneration($taskId)) {
					$res->pushError(WaicFrame::_()->getErrors());
				} else {
					//$res->addData('taskUrl', $workspace->getTaskUrl($taskId, $this->_code));
					$res->addData('redirect', $this->getModule()->getTrainingUrl('', '', 'embeds'));
				}
			}
		}
		/*if (!$error) {
			$res->addData('redirect', $url);
		}*/
		
		return $res->ajaxExec();
	}

	public function getEmbedResultsBulk() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
		$task = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTask($taskId);
		$mode = WaicUtils::getArrayValue($task, 'mode');
		$result = false;
		if ('embedding' == $mode) {
			$emId = WaicUtils::getArrayValue($task, 'obj_id', 0, 1);
			$result = $this->getModel('emchunks')->getChunksResultsList($params, $emId);
		}
		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);
			
			$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
			$taskModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
			$task = $taskModel->getTask($taskId);
			$res->task = $task;
			$res->actions = $taskModel->getTaskActions($taskId, $task['status']);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function getDatasetResultsBulk() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
		$task = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTask($taskId);
		$mode = WaicUtils::getArrayValue($task, 'mode');
		$result = false;
		if ('dataset' == $mode) {
			$dsId = WaicUtils::getArrayValue($task, 'obj_id', 0, 1);
			$result = $this->getModel('dsposts')->getPostResultsList($params, $dsId);
		}
		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);
			
			$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
			$taskModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
			$task = $taskModel->getTask($taskId);
			$res->task = $task;
			$res->actions = $taskModel->getTaskActions($taskId, $task['status']);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function searchPostsList() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$result = $this->getModel()->searchPostsList($params);

		if ($result) {
			$res->data = $result['data'];

			$res->recordsFiltered = $result['total'];
			$res->recordsTotal = $result['total'];
			$res->draw = WaicUtils::getArrayValue($params, 'draw', 0, 1);

		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
}
