<?php
class WaicPostslinks extends WaicModule {
	public function init() {
		WaicDispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
		//WaicDispatcher::addFilter('getWorkspaceFeatures', array($this, 'activateWorkspaceFeatures'));
		WaicDispatcher::addFilter('getOptionsDefaults', array($this, 'addPostsLinksOptions'));
		WaicDispatcher::addFilter('addPostFields_postslinks', array($this, 'addPostFields'));
		WaicDispatcher::addFilter('getPromptVarOptions', array($this, 'addPromptVarOptions'));
		WaicDispatcher::addFilter('publishResults_postslinks', array($this, 'addPublishResults'), 10, 3);
	}
	/*public function activateWorkspaceFeatures( $features ) {
		$features['posts']['blocks']['links']['active'] = true;
		$features['posts']['blocks']['links']['add'] = '';
		return $features;
	}*/
	
	public function addAdminTab( $tabs ) {
		$code = 'workspace';
		$tabs['postslinks'] = array(
			'label'      => esc_html__( 'Smart Content Crosslinking', 'ai-copilot-content-generator' ),
			'callback'   => array( $this, 'showLinksTabContent' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		return $tabs;
	}
	
	public function showLinksTabContent() {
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
	public function getFieldsTabsList( $current = '' ) {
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
	public function addPostsLinksOptions( $options ) {
		return $this->getModel()->addPostsLinksOptions($options);
	}
	public function addPromptVarOptions( $options ) {
		return $this->getModel()->addPromptVarOptions($options);
	}
	public function addPublishResults( $found, $data ) {
		return $this->getModel()->addPublishResults($found, $data);
	}
}
