<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = WaicUtils::getArrayValue($props['options'], 'prompts', array(), 2);
$defaults = WaicUtils::getArrayValue($props['defaults'], 'prompts', array(), 2);
?>
<section class="wbw-body-options-prompts">
	<div class="wbw-group-title">
		<?php esc_html_e('Content Crosslinking', 'ai-copilot-content-generator'); ?>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Generate paragraph', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[links_paragraph]', array(
					'value' => WaicUtils::getArrayValue($options, 'links_paragraph', $defaults['links_paragraph']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Paragraph Placement', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[links_place]', array(
					'value' => WaicUtils::getArrayValue($options, 'links_place', $defaults['links_place']),
				));
				?>
		</div>
	</div>
</section>