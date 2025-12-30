<?php
class WaicProductsfields extends WaicModule {
	public function init() {
		WaicDispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
		//WaicDispatcher::addFilter('getWorkspaceFeatures', array($this, 'activateWorkspaceFeatures'));
		WaicDispatcher::addFilter('getOptionsDefaults', array($this, 'addProductsFieldsOptions'));
		WaicDispatcher::addFilter('addPostFields_productsfields', array($this, 'addPostFields'));
		WaicDispatcher::addFilter('getPromptVarOptions', array($this, 'addPromptVarOptions'));
		
		add_action('admin_head-edit.php', array($this, 'addCustomProductsButton'));
		add_action('add_meta_boxes', array($this, 'addCustomProductMetaBox'));
	}
	
	/*public function activateWorkspaceFeatures( $features ) {
		$features['']['blocks']['productsfields']['active'] = true;
		$features['']['blocks']['productsfields']['add'] = '';
		return $features;
	}*/
	
	public function addAdminTab( $tabs ) {
		$code = 'workspace';
		$tabs['productsfields'] = array(
			'label'      => esc_html__('WooCommerce Product Fields Generator', 'ai-copilot-content-generator'),
			'callback'   => array( $this, 'showFieldsTabContent' ),
			'hidden'     => 1,
			'sort_order' => 0,
			'bread'      => true,
			'last_Id' => 'waicTaskNameWrapper',
		);
		return $tabs;
	}
	
	public function showFieldsTabContent() {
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
		return $this->getModel()->addProductstFields($fields);
	}
	public function addProductsFieldsOptions( $options ) {
		return $this->getModel()->addProductsFieldsOptions($options);
	}
	public function addPromptVarOptions( $options ) {
		return $this->getModel()->addPromptVarOptions($options);
	}
	public function addCustomProductsButton() {
		global $typenow;

		if ('product' == $typenow) {
			$customUrl = admin_url('admin.php?page=waic-workspace&tab=productsfields');
			WaicFrame::_()->addStyle('wbw-for-all-admin-' . WAIC_CODE, WAIC_CSS_PATH . 'wbw-for-all-admin.css');
			echo "<script type=\"text/javascript\">
				jQuery(document).ready(function($)
				{
					jQuery(jQuery('.wrap .page-title-action:last')).after('<a href=\"" . esc_url($customUrl) . "\" class=\"page-title-action waic-button waic-active-button waic-main-button\">" . esc_html__('AI Bulk Product Field Generator', 'ai-copilot-content-generator') . "</a>');
				});
			</script>";
		}
	}

	public function addCustomProductMetaBox() {
		global $typenow;
		if ('product' == $typenow) {
			WaicFrame::_()->addStyle('wbw-for-all-admin-' . WAIC_CODE, WAIC_CSS_PATH . 'wbw-for-all-admin.css');
			add_meta_box(
				'waic_woo_fields',
				'AIWU',
				array($this, 'renderCustomProductMetaBox'),
				'product',
				'side',
				'high'
			);
		}
	}

	public function renderCustomProductMetaBox( $post ) {
		$customUrl = admin_url('admin.php?page=waic-workspace&tab=productsfields');
		echo '<p>' . esc_html__('Generate the WooCommerce fields.', 'ai-copilot-content-generator') . '</p>';
		echo "<a href=\"" . esc_url($customUrl) . '&prodid=' . esc_attr($post->ID) . "\" class=\"button waic-button waic-active-button waic-main-button\">" . esc_html__('Generate', 'ai-copilot-content-generator') . '</a>';
		echo "<a href=\"" . esc_url($customUrl) . "\" class=\"button waic-button waic-active-button waic-minor-button\">" . esc_html__('AI Bulk Product Field Generator', 'ai-copilot-content-generator') . '</a>';
	}
}
