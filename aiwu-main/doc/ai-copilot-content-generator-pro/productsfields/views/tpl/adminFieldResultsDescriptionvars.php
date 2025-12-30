<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$pcData = $props['pc_data'];
$params = $pcData['params'];
$variations = WaicUtils::getArrayValue($params, 'variations', array(), 2);
$tDescriptions = WaicUtils::getArrayValue($data, 'r', array(), 2);
?>
<?php foreach ($tDescriptions as $n => $description) { ?>
<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="descriptionvars" data-refresh-num="<?php echo esc_attr($n); ?>">
	<div class="wbw-settings-label col-2"><?php echo ( 1 == $n ? esc_html($fields[$field]['label']) : '' ); ?></div>
	<div class="wbw-settings-fields col-10 waic-editable">
		<i class="fa fa-refresh wbw-refresh-button<?php echo esc_attr(empty($description['s']) ? ' waic-invisible' : ''); ?>"></i>
		<div class="wbw-settings-label wbw-settings-label-num">#<?php echo esc_html(WaicUtils::getArrayValue($variations, $n, 0, 1)); ?></div>
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::textarea('descriptionvars[' . $n . ']', array(
				'value' => empty($description['s']) ? $props['loading_text'] : ( 2 == $description['s'] ? WaicUtils::getArrayValue($description, 'm', $props['error_text']) : WaicUtils::getArrayValue($description, 'r', $props['loading_text']) ),
				'attrs' => 'class="waic-results-' . $description['s'] . '"',
				'rows' => 4,
			));
		?>
		</div>
	</div>
</div>
<?php } ?>
