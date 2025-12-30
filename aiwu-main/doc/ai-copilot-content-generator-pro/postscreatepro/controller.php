<?php
class WaicPostscreateproController extends WaicController {
	
	public function getNoncedMethods() {
		return array('getPostsResultsBulk');
	}
	public function getPostsResultsBulk() {
		$res = new WaicResponse();
		$res->ignoreShellData();

		$params = WaicReq::get('post');
		$result = $this->getModel()->getBulkResultsList($params, WaicReq::getVar('feature'), WaicReq::getVar('param'));
		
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
}
