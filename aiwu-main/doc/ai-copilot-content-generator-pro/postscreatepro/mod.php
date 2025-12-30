<?php
class WaicPostscreatepro extends WaicModule {
	public function init() {
		parent::init();

		WaicDispatcher::addAction('addPostsCreateAssets', array($this, 'addPostsCreateAssets'));
		WaicDispatcher::addAction('addPostsResultsAssets', array($this, 'addPostsResultsAssets'));
		WaicDispatcher::addFilter('addLangPostsCreate', array($this, 'addLangPostsCreate'));
		WaicDispatcher::addFilter('addLangPostsResults', array($this, 'addLangPostsResults'));
		WaicDispatcher::addFilter('controlTaskParameters', array($this, 'controlTaskParameters'), 10, 2);
		WaicDispatcher::addFilter('convertTaskParameters', array($this, 'convertTaskParameters'), 10, 2);
	}
	public function addPostsCreateAssets() {
		$assets = WaicAssets::_();
		$assets->loadDataTables(array('responsive'));
		WaicFrame::_()->addScript('waic-posts-create-pro', $this->getModPath() . 'assets/js/admin.postscreate.pro.js');
	}
	public function addPostsResultsAssets() {
		$assets = WaicAssets::_();
		$assets->loadDataTables(array('responsive'));
		WaicFrame::_()->addScript('waic-posts-results-bulk', WaicFrame::_()->getModule('postscreate')->getModPath() . 'assets/js/admin.postsresults.bulk.js');
	}
	public function addLangPostsCreate( $lang ) {
		$l = array(
			'emptyTable' => esc_html__('Topic & Keywords not yet created', 'ai-copilot-content-generator'),
			'pageNext' => esc_html__('Next', 'ai-copilot-content-generator'),
			'pagePrev' => esc_html__('Prev', 'ai-copilot-content-generator'),
			'lengthMenu' => esc_html__('per page', 'ai-copilot-content-generator'),
			'pageAll' => esc_html__('All', 'ai-copilot-content-generator'),
		);
		return array_merge($lang, $l);
	}
	public function addLangPostsResults( $lang ) {
		$l = array(
			'emptyTable' => '',
			'tableLoading' => esc_html__('Loading...', 'ai-copilot-content-generator'),
			'pageNext' => esc_html__('Next', 'ai-copilot-content-generator'),
			'pagePrev' => esc_html__('Prev', 'ai-copilot-content-generator'),
			'lengthMenu' => esc_html__('per page', 'ai-copilot-content-generator'),
			'waiting-btn' => esc_html__('Waiting...', 'ai-copilot-content-generator'),
			'confirm-delete' => esc_html__('Are you sure you want to delete the selected posts?', 'ai-copilot-content-generator'),
		);
		return array_merge($lang, $l);
	}
	public function convertTaskParameters( $params, $toDB ) {
		if ($toDB) {
			if (isset($params['bulk']) && isset($params['bulk']['topics'])) {
				$params['bulk']['topics'] = json_decode(stripslashes($params['bulk']['topics']));
			}
		}
		return $params;
	}
	public function controlTaskParameters( $error, $params ) {
		$common = WaicUtils::getArrayValue($params, 'common', array(), 2);
		$e = __('Not all required PRO fields are specified', 'ai-copilot-content-generator');
		if (!empty($common)) {
			$mode = WaicUtils::getArrayValue($common, 'mode', '', 0, array('single', 'bulk'));
			if ('bulk' == $mode) {
				$bulk = WaicUtils::getArrayValue($params, 'bulk', array(), 2);
				if (empty($bulk)) {
					return $e . '.';
				}
				$topics = WaicUtils::getArrayValue($bulk, 'topics', array());
				if (is_string($topics)) {
					$topics = json_decode(stripslashes($topics));
				}
				if (empty($topics)) {
					return $e . ': ' . __('Topic & Keywords', 'ai-copilot-content-generator');
				}
			}
		}
		return $error;
	}
}
