<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = array('' => __('Generate based on current product details and user input', 'ai-copilot-content-generator'));
$fExcerpt = WaicUtils::getArrayValue(WaicUtils::getArrayValue($props['settings'], 'fields', array(), 2), 'excerpt', array(), 2);
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mode', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('This setting determines how the product short description will be generated.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[excerpt][mode]', array(
				'options' => $options,
				'value' => WaicUtils::getArrayValue($fExcerpt, 'mode'),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Maximum characters', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Specify the maximum number of characters for the product short description. This ensures the short description stays concise and within platform or SEO guidelines.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[excerpt][length]', array(
				'value' => WaicUtils::getArrayValue($fExcerpt, 'length', 120, 1),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row wbw-settings-top">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra context or specific instructions to refine the generation of the excerpt. This helps customize the excerpt to better match your specific requirements or preferences.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::textarea('fields[excerpt][prompt]', array(
				'value' => WaicUtils::getArrayValue($fExcerpt, 'prompt', ''),
				'rows' => 4,
			));
			?>
	</div>
</div>
