<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$options = WaicUtils::getArrayValue($props['fields'], 'reviews', array(), 2);
$fReviews = WaicUtils::getArrayValue(WaicUtils::getArrayValue($props['settings'], 'fields', array(), 2), 'reviews', array(), 2);
$users = WaicFrame::_()->getModule('workspace')->getUsersList();
$now = WaicUtils::getFormatedDateTime(WaicUtils::getTimestamp());
$to = WaicUtils::addDays(2);
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Select user', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the users who will appear as authors of the reviews. This helps add a personal touch to the product reviews.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectlist('fields[reviews][users]', array(
				'options' => $users,
				'value' => WaicUtils::getArrayValue($fReviews, 'users'),
			));
			?>
	</div>
</div>
<?php 
$tMode = WaicUtils::getArrayValue($fReviews, 'count_mode', 'fixed');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Number of comments', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Set a specific number of reviews to be generated for each product.Or define a range for the number of reviews to be generated for each product. The system will randomly select a number within this range.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[reviews][count_mode]', array(
				'options' => $options['counts'],
				'value' => $tMode,
				'attrs' => 'class="wbw-small-field"',
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'fixed' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][count_mode]" data-select-value="fixed">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Count reviews', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Set a specific number of reviews to be generated for each product', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[reviews][count]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'count', 3, 1),
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'random' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][count_mode]" data-select-value="random">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Range', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Define a range for the number of reviews to be generated for each product.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[reviews][count_from]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'count_from', 1, 1),
			));
			?>
		<div class="wbw-settings-label">-</div>
		<?php 
			WaicHtml::number('fields[reviews][count_to]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'count_to', 5, 1),
			));
			?>
	</div>
</div>
<?php 
$tMode = WaicUtils::getArrayValue($fReviews, 'rate_mode', 'fixed');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Rating range', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Set a specific star rating for all generated reviews. Or define a range of star ratings for reviews. The system will randomly assign a rating within this range for each review.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[reviews][rate_mode]', array(
				'options' => $options['rates'],
				'value' => $tMode,
				'attrs' => 'class="wbw-small-field"',
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'fixed' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][rate_mode]" data-select-value="fixed">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Number of stars', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Set a specific star rating for all generated reviews', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[reviews][rate]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'rate', 5, 1),
				'attrs' => 'min="1" max="5"',
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'random' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][rate_mode]" data-select-value="random">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Range', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Define a range of star ratings for reviews', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::number('fields[reviews][rate_from]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'rate_from', 3, 1),
				'attrs' => 'min="1" max="5"',
			));
			?>
		<div class="wbw-settings-label">-</div>
		<?php 
			WaicHtml::number('fields[reviews][rate_to]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'rate_to', 5, 1),
				'attrs' => 'min="1" max="5"',
			));
			?>
	</div>
</div>
<?php 
$tMode = WaicUtils::getArrayValue($fReviews, 'date_mode', 'fixed');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Review Date', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Specify a single date for all generated reviews. Or define a date range for the reviews. The system will randomly assign a date within this range for each review.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('fields[reviews][date_mode]', array(
				'options' => $options['dates'],
				'value' => $tMode,
				'attrs' => 'class="wbw-small-field"',
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'fixed' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][date_mode]" data-select-value="fixed">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Select date', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Specify a single date for all generated reviews', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::text('fields[reviews][date]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'date', $now),
				'attrs' => 'class="wbw-field-datetime"',
			));
			?>
	</div>
</div>
<?php 
$hidden = ( 'random' == $tMode ? '' : ' wbw-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="fields[reviews][date_mode]" data-select-value="random">
	<div class="wbw-settings-label col-2"><?php esc_html_e('From', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Define a date range for the reviews.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::text('fields[reviews][date_from]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'date_from', $now),
				'attrs' => 'class="wbw-field-datetime"',
			));
			?>
		<div class="wbw-settings-label">-</div>
		<?php 
			WaicHtml::text('fields[reviews][date_to]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'date_to', $to),
				'attrs' => 'class="wbw-field-datetime"',
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row wbw-settings-top">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide extra context or details to customize the tone, content, or style of the reviews. This helps ensure the reviews align with your product\'s characteristics and audience.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::textarea('fields[reviews][prompt]', array(
				'value' => WaicUtils::getArrayValue($fReviews, 'prompt', ''),
				'rows' => 4,
			));
			?>
	</div>
</div>

