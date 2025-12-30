<?php
class WaicPostsRss extends WaicModule {
	public function init() {
		WaicDispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
		//WaicDispatcher::addFilter('getWorkspaceFeatures', array($this, 'activateWorkspaceFeatures'));
		WaicDispatcher::addFilter('addPostFields_postsrss', array($this, 'addPostFields'));
		WaicDispatcher::addFilter('getOptionsDefaults', array($this, 'addRssSocialOptions'));
		WaicDispatcher::addFilter('addTaskColumns_postsrss', array($this, 'addTaskColumns'), 10, 3);
		WaicDispatcher::addFilter('getPromptVarOptions', array($this, 'addPromptVarOptions'));
	}
	
	/*public function activateWorkspaceFeatures( $features ) {
		$features['posts']['blocks']['rss']['active'] = true;
		$features['posts']['blocks']['rss']['add'] = '';
		return $features;
	}*/
	
	public function addAdminTab( $tabs ) {
		$code = 'workspace';
		$tabs['postsrss'] = array(
			'label'      => esc_html__( 'RSS-Based Blog & Social Media Automation', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showRssTabContent' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		return $tabs;
	}
	
	public function showRssTabContent() {
		$taskId = WaicReq::getVar('task_id');
		$title = __( 'Your Scenario name', 'ai-copilot-content-generator' );
		if (!empty($taskId)) {
			$task = WaicFrame::_()->getModule('workspace')->getModel('tasks')->getTask($taskId);
			if ($task && !empty($task['id'])) {
				WaicFrame::_()->getModule('adminmenu')->setLastBread(WaicUtils::getArrayValue($task, 'title', $title));
				$showSettings = WaicReq::getVar('show_settings') == 1;
				if (empty($task['status']) || 9 == $task['status'] || $showSettings) {
					return $this->getView()->showCreateTabContent($task['id'], $task, $showSettings);
				}
				return $this->getView()->showResultTabContent($task);
			}
		}
		WaicFrame::_()->getModule('adminmenu')->setLastBread($title);
		return $this->getView()->showCreateTabContent($taskId);
	}
	public function getRssTabsList( $current = '' ) {
		$tabs = array(
			'params' => array(
				'class' => '',
				'pro' => false,
				'label' => __('Generation', 'ai-copilot-content-generator'),
			),
			'api' => array(
				'class' => '',
				'pro' => false,
				'label' => __('API settings', 'ai-copilot-content-generator'),
			),
		);

		if (empty($current) || !isset($tabs[$current])) {
			reset($tabs);
			$current = key($tabs);
		}
		$tabs[$current]['class'] .= ' current';
		
		return $tabs;
	}
	public function addPostFields( $fields ) {
		return $this->getModel()->addPostFields($fields);
	}
	public function addRssSocialOptions( $options ) {
		return $this->getModel()->addRssSocialOptions($options);
	}
	public function addTaskColumns( $columns, $params, $taskId ) {
		$columns = $this->getModel()->addTaskColumns($columns, $params);
		return $columns;
	}
	public function addPromptVarOptions( $options ) {
		return $this->getModel()->addPromptVarOptions($options);
	}
}
