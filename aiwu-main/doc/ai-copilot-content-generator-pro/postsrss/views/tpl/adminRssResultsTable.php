<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$task = $props['task'];
//$results = $props['results'];
$pcData = $props['pc_data'];
$results = $pcData['results'];
$fields = $props['fields'];
$socials = $props['socials'];
$tplPath = $props['tpl_path'];
//$workspace = WaicFrame::_()->getModule('workspace');
//var_dump($results);
//$params = WaicUtils::getArrayValue($task, 'params', array(), 2);
//$order = WaicUtils::getArrayValue($task, 'params', array(), 2);
?>
<div class="waic-post-results" data-post="<?php echo esc_attr($pcData['id']); ?>" data-post-status="<?php echo esc_attr($pcData['status']); ?>" data-can-publish="<?php echo $pcData['can_publish'] ? 1 : 0; ?>" data-can-update="<?php echo $pcData['can_update'] ? 1 : 0; ?>">
<?php 
foreach ($results as $block => $data) { 
	$field = strpos($block, 'custom') === 0 ? 'custom' : $block;
	if (isset($fields[$field]) && empty($fields[$field]['hidden'])) {
		$fileName = 'adminFieldResults' . waicStrFirstUp($field) . '.php';
		include_once file_exists(stream_resolve_include_path($fileName)) ? $fileName : $tplPath . $fileName; 
		
		//include 'adminFieldResults' . waicStrFirstUp($field) . '.php';
	} else if (isset($socials[$block])) {
		?>
			<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="<?php echo esc_attr($block); ?>">
				<div class="wbw-settings-label col-2"><?php echo esc_html($socials[$block]['label']); ?></div>
				<div class="wbw-settings-fields col-10 waic-editable">
					<i class="fa fa-refresh wbw-refresh-button<?php echo esc_attr(empty($data['g']) || empty($data['s']) ? ' waic-invisible' : ''); ?>"></i>
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::textarea($block, array(
							'value' => empty($data['s']) ? $props['loading_text'] : ( 2 == $data['s'] ? WaicUtils::getArrayValue($data, 'm', $props['error_text']) : WaicUtils::getArrayValue($data, 'r', $props['loading_text']) ),
							'attrs' => 'class="waic-results-' . $data['s'] . '"',
							'rows' => 4,
						));
					?>
					</div>
				</div>
			</div>
			<?php
	}
}
?>
</div>