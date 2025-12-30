<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$task = $props['task'];
$chunk = $props['chunk'];
//$results = $pcData['results'];
//$fields = $props['fields'];
//$tplPath = $props['tpl_path'];
?>
<div class="waic-post-results" data-post="<?php echo esc_attr($chunk['id']); ?>" data-post-status="<?php echo esc_attr($chunk['status']); ?>" data-can-publish="<?php echo $chunk['can_publish'] ? 1 : 0; ?>" data-can-update="<?php echo $chunk['can_update'] ? 1 : 0; ?>">
<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="chunk">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Chunk text', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10 waic-editable">
		<i class="fa fa-refresh wbw-refresh-button waic-invisible"></i>
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::textarea('chunk', array(
				'value' => $chunk['chunk'],
				'attrs' => 'class="waic-results-1"',
				'rows' => 5,
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="chunk">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Vectors', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10 waic-editable">
		<i class="fa fa-refresh wbw-refresh-button waic-invisible"></i>
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::textarea('vectors', array(
				'value' => implode(',', $chunk['results']),
				'attrs' => 'class="waic-results-1"',
				'rows' => 5,
			));
			?>
		</div>
	</div>
</div>

</div>