<?php
class WaicLicenseController extends WaicController {
	public function activate() {
		$res = new WaicResponse();
		if ($this->getModel()->activate(WaicReq::get('post'))) {
			$res->addMessage(esc_html__('Done', 'ai-copilot-content-generator'));
		} else {
			$res->pushError(WaicFrame::_()->getErrors());
		}
		$res->ajaxExec();
	}
	public function dismissNotice() {
		$res = new WaicResponse();
		WaicFrame::_()->getModule('options')->getModel()->save('dismiss_pro_opt', 1);
		$res->ajaxExec();
	}
	public function getPermissions() {
		return array(
			WAIC_USERLEVELS => array(
				WAIC_ADMIN => array('activate', 'dismissNotice'),
			),
		);
	}
}
