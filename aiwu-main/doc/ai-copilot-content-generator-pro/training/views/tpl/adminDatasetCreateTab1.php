<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//$props = $this->props;
$formats = $props['formats'];
$separators = $props['separators'];
$params = WaicUtils::getArrayValue($props['settings'], 'source1', array(), 2);
$format = WaicUtils::getArrayValue($params, 'format', 0);
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('File Upload', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Upload a file containing either unstructured text or structured prompt-completion data. Supported file types: .txt, .csv, .json', 'ai-copilot-content-generator'); ?>">
		<button id="waicUploadFile" class="wbw-button wbw-button-small m-0" type="button"><?php esc_html_e('Upload', 'ai-copilot-content-generator'); ?></button>
		<?php 
			WaicHtml::hidden('source1[file]', array('value' => '', 'attrs' => 'id="waicFileInput"')); 
			WaicHtml::checkbox('file_uploaded', array('checked' => false, 'attrs' => 'id="waicFileMark" class="waic-hidden wbw-nosave"')); 
		?>
		<div class="waic-uploaded-name"></div>
	</div>
</div>
<div class="wbw-settings-form row wbw-hidden" data-parent-check="file_uploaded">
	<div class="wbw-settings-label col-2"><?php esc_html_e('File Type', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Detected based on the file extension.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::text('source1[ext]', array(
				'value' => '',
				'attrs' => 'class="wbw-medium-field" readonly="readonly"',
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row wbw-hidden" data-parent-check="file_uploaded">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset Type', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Dataset type inferred from file structure. You can change this manually if needed.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source1[format]', array(
				'options' => $formats,
				'value' => $format,
			));
			?>
		</div>
	</div>
</div>
<?php 
$hidden = ( 1 == $format ? '' : ' waic-hidden' );
?>
<div class="wbw-settings-form row wbw-hidden<?php echo esc_attr($hidden); ?> for-csv" data-parent-check="file_uploaded" data-parent-select2="source1[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Separator', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the character used to separate columns in your file. Common separators include comma, semicolon, colon, or tab.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source1[separator]', array(
				'options' => $separators,
				'value' => ',',
				'attrs' => 'class="wbw-medium-field"',
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row wbw-hidden<?php echo esc_attr($hidden); ?> for-csv" data-parent-check="file_uploaded" data-parent-select2="source1[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mapping “Prompt”', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the column that contains the input text or question (prompt) for each training pair.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source1[mapping_prompt]', array(
				'options' => array(),
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row wbw-hidden<?php echo esc_attr($hidden); ?> for-csv" data-parent-check="file_uploaded" data-parent-select2="source1[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Mapping “Completion”', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the column that contains the expected output or answer (completion) for each prompt.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source1[mapping_completion]', array(
				'options' => array(),
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-group-title">
	<?php esc_html_e('Preview', 'ai-copilot-content-generator'); ?>
	<button class="wbw-button wbw-button-small waic-reset-preview">
		<i class="fa fa-refresh"></i>
	</button>
</div>
<div class="wbw-settings-form wbw-settings-top row<?php echo ( 0 == $format ? '' : ' waic-hidden' ); ?>" data-parent-select2="source1[format]" data-select-value2="0">
	<div class="wbw-settings-fields col-12">
		<?php 
			WaicHtml::textarea('source1[data_prompt]', array(
				'value' => '',
				'rows' => 8,
				//'attrs' => 'id="waicDataPrompt"',
			));
			?>
	</div>
</div>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source1[format]" data-select-value2="1">
	<div class="waic-table-data col-12">
		<div class="wbw-table-list">
			<table id="waicDataFileList">
				<thead>
					<tr>
						<th><?php esc_html_e('Prompt', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Completion', 'ai-copilot-content-generator'); ?></th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
	<?php 
		WaicHtml::hidden('source1[data]', array('value' => '', 'attrs' => 'id="waicDataFileInput"'));
	?>
</div>
