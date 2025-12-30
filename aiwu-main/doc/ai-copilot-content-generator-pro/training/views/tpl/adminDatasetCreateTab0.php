<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//$props = $this->props;
$formats = $props['formats'];
$params = WaicUtils::getArrayValue($props['settings'], 'source0', array(), 2);
$format = WaicUtils::getArrayValue($params, 'format', 0);
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset Type', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the format of your dataset. Use \'Raw Text\' for unstructured content or \'Prompt → Completion\' for training with input-output pairs.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source0[format]', array(
				'options' => $formats,
				'value' => $format,
				'attrs' => 'id="waicFormatData"',
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form wbw-settings-top row<?php echo ( 0 == $format ? '' : ' waic-hidden' ); ?>" data-parent-select2="source0[format]" data-select-value2="0">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Input text', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter any unstructured text you want to include in the dataset for embedding or reference.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::textarea('source0[data_prompt]', array(
				'value' => '',
				'rows' => 8,
				//'attrs' => 'id="waicDataPrompt"',
			));
			?>
		</div>
	</div>
</div>
<?php 
$hidden = ( 1 == $format ? '' : ' waic-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source0[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Input data', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter training data as pairs of prompts and completions. Each row will be used as an input-output example during fine-tuning.', 'ai-copilot-content-generator'); ?>">
		<button id="waicAddData" class="wbw-button wbw-button-small m-0" type="button"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
		<button id="waicDeleteData" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Delete', 'ai-copilot-content-generator'); ?></button>
	</div>
</div>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source0[format]" data-select-value2="1">
	<div class="waic-table-data col-12">
		<div class="wbw-table-list">
			<table id="waicDataList">
				<thead>
					<tr>
						<th><input type="checkbox" class="waicCheckAll"></th>
						<th><?php esc_html_e('Prompt', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Completion', 'ai-copilot-content-generator'); ?></th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
	<?php 
		WaicHtml::hidden('source0[data]', array('value' => '', 'attrs' => 'id="waicDataInput"'));
	?>
</div>
<div id="waicDataListDialog" class="wbw-hidden" title="<?php esc_attr_e('Set Prompt → Completion data', 'ai-copilot-content-generator'); ?>">
	<div class="wbw-settings-form"><?php esc_html_e('Enter each pair of Prompt → Completion on a new line. Separate the Prompt and Completion with a colon.', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields">
	<?php 
		WaicHtml::textarea('', array(
			'value' => '',
			'attrs' => 'class="wbw-fullwidth"',
			'rows' => 10,
		));
		?>
	</div>
</div>