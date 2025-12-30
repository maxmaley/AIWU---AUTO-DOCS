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
		<?php esc_html_e('RSS-Based Articles', 'ai-copilot-content-generator'); ?>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Rephrase the original title', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[rss_title_topic]', array(
					'value' => WaicUtils::getArrayValue($options, 'rss_title_topic', $defaults['rss_title_topic']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Generate title based on article', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[rss_title_body]', array(
					'value' => WaicUtils::getArrayValue($options, 'rss_title_body', $defaults['rss_title_body']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Body', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[rss_body]', array(
					'value' => WaicUtils::getArrayValue($options, 'rss_body', $defaults['rss_body']),
				));
				?>
		</div>
	</div>
	<div class="wbw-group-title">
		<?php esc_html_e('Social Media Posts', 'ai-copilot-content-generator'); ?>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Facebook', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[facebook]', array(
					'value' => WaicUtils::getArrayValue($options, 'facebook', $defaults['facebook']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('X (Twitter)', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[twitter]', array(
					'value' => WaicUtils::getArrayValue($options, 'twitter', $defaults['twitter']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Instagram', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[instagram]', array(
					'value' => WaicUtils::getArrayValue($options, 'instagram', $defaults['instagram']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Linkedin', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[linkedin]', array(
					'value' => WaicUtils::getArrayValue($options, 'linkedin', $defaults['linkedin']),
				));
				?>
		</div>
	</div>
</section>