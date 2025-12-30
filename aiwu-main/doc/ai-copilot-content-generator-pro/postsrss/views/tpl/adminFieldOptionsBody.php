<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = WaicUtils::getArrayValue($props['fields'], 'body', array(), 2);
$fBody = WaicUtils::getArrayValue(WaicUtils::getArrayValue($props['settings'], 'fields', array(), 2), 'body', array(), 2);
$tMode = WaicUtils::getArrayValue($fBody, 'mode', 'single');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mode', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose how the body of the article will be generated.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[body][mode]', array(
				'options' => $options['modes'],
				'value' => $tMode,
				'attrs' => 'id="waicBodyMode"',
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Source link', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Add a link to the source in the article.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[body][source_link]', array(
				'options' => $options['source_links'],
				'value' => WaicUtils::getArrayValue($fBody, 'source_link', 'yes'),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row wbw-settings-top">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra context or specific instructions to refine the generation of the article body. This prompt will help customize the content based on your specific requirements or preferences.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::textarea('fields[body][prompt]', array(
				'value' => WaicUtils::getArrayValue($fBody, 'prompt', ''),
				'rows' => 4,
			));
			?>
	</div>
</div>
