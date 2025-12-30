<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicPostsRssController extends WaicController {

	protected $_code = 'postsrss';

	public function getNoncedMethods() {
		return array('startGeneration', 'doActionTask', 'activedSchedule', 'getSocialPost');
	}
	
	public function startGeneration() {
		$res = new WaicResponse();
		$params = WaicReq::getVar('params', 'post');
		$error = '';
		if (!$this->getModel()->controlTaskParameters($params, $error)) {
			$res->pushError($error);
		} else {
			$workspace = WaicFrame::_()->getModule('workspace');
			$params = $this->getModel()->convertTaskParameters($params);

			$id = $workspace->getModel('tasks')->saveTask('postsrss', WaicReq::getVar('task_id', 'post'), $params);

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
			if (!$error) {
				$res->addData('taskUrl', WaicFrame::_()->getModule('workspace')->getTaskUrl($id, 'postsrss'));
			}
		}
		return $res->ajaxExec();
	}
	/*public function loginSocials() {
		$res = new WaicResponse();
		$social = WaicReq::getVar('social', 'post');
		$id = WaicReq::getVar('app_id', 'post');
		$secret = WaicReq::getVar('app_secret', 'post');
		$model = $this->getModel($social);
		if ($model) {
			//$model->login($id, $secret);
			$model->publicPost();
		}
		return $res->ajaxExec();
	}*/
	public function getSocialPost() {
		$res = new WaicResponse();
		$taskId = WaicReq::getVar('task_id', 'post');
		$postId = WaicReq::getVar('post_id', 'post');
		$social = WaicReq::getVar('social', 'post');
		
		$html = $this->getModel()->getSocialPost($taskId, $postId, $social);
		if ($html) {
			$res->data = $html;
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		return $res->ajaxExec();
	}
	public function activedSchedule() {
		$res = new WaicResponse();
		$taskId = WaicReq::getVar('task_id', 'post');
		$isOn = WaicReq::getVar('is_on', 'post');

		if (!$this->getModel()->activedSchedule($taskId, $isOn)) {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		WaicFrame::_()->getModule('workspace')->runSchedulededTask(true);
		return $res->ajaxExec();
	}
	public function doActionTask() {
		$res = new WaicResponse();
		$taskId = WaicReq::getVar('task_id', 'post');
		$action = WaicReq::getVar('task_action', 'post');
		$param = WaicReq::getVar('param', 'post');
		
		switch ($action) {
			case 'cancel':
				$cancelled = WaicReq::getVar('deleted', 'post');
				$result = empty($cancelled) ? true : $this->getModel()->cancelTaskEtaps($taskId, $cancelled);
				break;
			default:
				//$result = WaicDispatcher::applyFilters('doActionTask_' . $feature, true);
			
				$result = true;
				break;
		}
		if (-1 === $result) {
			$res->confirm = WaicFrame::_()->getErrors();
		} else if (!$result) {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		return $res->ajaxExec();
	}
}
