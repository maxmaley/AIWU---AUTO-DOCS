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
		<?php esc_html_e('WooCommerce Product Fields', 'ai-copilot-content-generator'); ?>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product name', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_title]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_title', $defaults['product_title']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product description', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_description]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_description', $defaults['product_description']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Variation description', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[variation_description]', array(
					'value' => WaicUtils::getArrayValue($options, 'variation_description', $defaults['variation_description']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Short description', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_excerpt]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_excerpt', $defaults['product_excerpt']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product categories', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_categories]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_categories', $defaults['product_categories']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product tags', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_tags]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_tags', $defaults['product_tags']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product image', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_image]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_image', $defaults['product_image']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Alt text for image', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_image_alt]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_image_alt', $defaults['product_image_alt']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Custom fields', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_custom]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_custom', $defaults['product_custom']),
				));
				?>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label wbw-settings-label-top col-2"><?php esc_html_e('Product review', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<?php 
				WaicHtml::textarea('prompts[product_reviews]', array(
					'value' => WaicUtils::getArrayValue($options, 'product_reviews', $defaults['product_reviews']),
				));
				?>
		</div>
	</div>
</section>