<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = WaicUtils::getArrayValue($props['socials'], 'instagram', array(), 2);
$sData = WaicUtils::getArrayValue(WaicUtils::getArrayValue($props['settings'], 'socials', array(), 2), 'instagram', array(), 2);
//$mode = WaicUtils::getArrayValue($fBody, 'mode', 'single');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mode', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose how the body of the article will be generated.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('socials[instagram][mode]', array(
				'options' => $options['modes'],
				'value' => WaicUtils::getArrayValue($sData, 'mode', ''),
				'attrs' => 'id="waicBodyMode"',
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row wbw-settings-top">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra context or specific instructions to refine the generation of the social media post. This prompt will help customize the content based on your specific requirements or preferences.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::textarea('socials[instagram][prompt]', array(
				'value' => WaicUtils::getArrayValue($sData, 'prompt', ''),
				'rows' => 4,
			));
			?>
	</div>
</div>
