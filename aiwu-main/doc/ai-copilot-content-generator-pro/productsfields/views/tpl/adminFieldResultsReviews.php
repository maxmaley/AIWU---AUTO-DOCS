<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$pcData = $props['pc_data'];
$params = $pcData['params'];
$reviewsData = WaicUtils::getArrayValue($params, 'reviews', array(), 2);
$reviews = WaicUtils::getArrayValue($data, 'r', array(), 2);

$users = WaicFrame::_()->getModule('workspace')->getUsersList();
$users['0'] = __('Guest', 'ai-copilot-content-generator'); 
//$users
?>
<?php foreach ($reviews as $n => $review) { ?>
<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="reviews" data-refresh-num="<?php echo esc_attr($n); ?>">
	<div class="wbw-settings-label col-2"><?php echo ( 1 == $n ? esc_html($fields[$field]['label']) : '' ); ?></div>
	<div class="wbw-settings-fields col-10 waic-editable">
		<i class="fa fa-refresh wbw-refresh-button<?php echo esc_attr(empty($review['s']) ? ' waic-invisible' : ''); ?>"></i>
		<div class="wbw-settings-column">
			<div class="wbw-settings-field">
			<?php 
				$rData = WaicUtils::getArrayValue($reviewsData, $n, array(), 2);
				//error_log('user='.WaicUtils::getArrayValue($rData, 'user', 0, 1));
				WaicHtml::selectbox('reviews[' . $n . '][user]', array(
					'options' => $users,
					'value' => WaicUtils::getArrayValue($rData, 'user', 0, 1),
					'attrs' => 'class="wbw-small-field waic-results-' . $review['s'] . '"',
				));
				WaicHtml::number('reviews[' . $n . '][rate]', array(
					'value' => WaicUtils::getArrayValue($rData, 'rate', 0, 1),
					'attrs' => 'class="wbw-small-field waic-results-' . $review['s'] . '" min="1" max="5"',
				));
				//error_log('date='.WaicUtils::getArrayValue($rData, 'date'));
				WaicHtml::text('reviews[' . $n . '][date]', array(
					'value' => WaicUtils::convertDateTimeToFront(WaicUtils::getArrayValue($rData, 'date')),
					'attrs' => 'class="wbw-small-field wbw-field-datetime waic-results-' . $review['s'] . '"',
				));
			?>
			</div>
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::textarea('reviews[' . $n . '][r]', array(
					'value' => empty($review['s']) ? $props['loading_text'] : ( 2 == $review['s'] ? WaicUtils::getArrayValue($review, 'm', $props['error_text']) : WaicUtils::getArrayValue($review, 'r', $props['loading_text']) ),
					'attrs' => 'class="waic-results-' . $review['s'] . '"',
					'rows' => 4,
				));
			?>
			</div>
		</div>
	</div>
</div>
<?php } ?>
