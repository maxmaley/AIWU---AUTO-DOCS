<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = array('' => __('Generate based on current product details and user input', 'ai-copilot-content-generator'));
$fDescription = WaicUtils::getArrayValue(WaicUtils::getArrayValue($props['settings'], 'fields', array(), 2), 'description', array(), 2);
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mode', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('This setting determines how the product description will be generated.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[description][mode]', array(
				'options' => $options,
				'value' => WaicUtils::getArrayValue($fDescription, 'mode'),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Maximum characters', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Specify the maximum number of characters for the product description. This ensures the description stays concise and within platform or SEO guidelines.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[description][length]', array(
				'value' => WaicUtils::getArrayValue($fDescription, 'length', 700, 1),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Generate descriptions for variations', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('If your product is variable, unique descriptions will be generated for each variation based on its attributes and the overall product information, in addition to the main product description.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::checkbox('fields[description][variations]', array(
				'checked' => WaicUtils::getArrayValue($fDescription, 'variations', 0),
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row wbw-settings-top">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra context or specific instructions specifically for generating the product description. This prompt will help refine the description to better match your specific requirements or preferences.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::textarea('fields[description][prompt]', array(
				'value' => WaicUtils::getArrayValue($fDescription, 'prompt', ''),
				'rows' => 4,
			));
			?>
	</div>
</div>
