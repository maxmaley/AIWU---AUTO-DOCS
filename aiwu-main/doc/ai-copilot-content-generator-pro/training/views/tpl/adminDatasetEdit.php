<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$dataset = $props['dataset'];
$source = WaicUtils::getArrayValue($dataset, 'source', 0);
$format = WaicUtils::getArrayValue($dataset, 'format', 0);
$formats = $props['formats'];
$data = $props['data'];
//$params = WaicUtils::getArrayValue($props['settings'], 'source0', array(), 2);

?>
<section class="wbw-body-options">
	<div id="waicEditNameDialog" class="wbw-hidden" title="<?php esc_attr_e('Enter a title for this dataset', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-fields">
			<?php 
				WaicHtml::text('', array(
					'value' => $props['ds_title'],
					'attrs' => 'id="waicNewName"',
				));
				?>
		</div>
	</div>
	<form id="waicDatasetForm" class="waic-dataset-content">
		<div class="wbw-settings-form row">
			<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset Type', 'ai-copilot-content-generator'); ?></div>
			<div class="wbw-settings-fields col-10">
				<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the format of your dataset. Use \'Raw Text\' for unstructured content or \'Prompt → Completion\' for training with input-output pairs.', 'ai-copilot-content-generator'); ?>">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::selectbox('format', array(
						'options' => $formats,
						'value' => $format,
						'attrs' => 'id="waicFormatData"',
					));
					?>
				</div>
			</div>
		</div>
		<div class="wbw-settings-form wbw-settings-top row<?php echo ( 0 == $format ? '' : ' wbw-hidden' ); ?>" data-parent-select="format" data-select-value="0">
			<div class="wbw-settings-label col-2"><?php esc_html_e('Input text', 'ai-copilot-content-generator'); ?></div>
			<div class="wbw-settings-fields col-10">
				<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter any unstructured text you want to include in the dataset for embedding or reference.', 'ai-copilot-content-generator'); ?>">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::textarea('data_prompt', array(
						'value' => empty($data) || empty($data[0]) ? '' : WaicUtils::getArrayValue($data[0], 'prompt'),
						'rows' => 8,
						'attrs' => 'id="waicDataPrompt"',
					));
					?>
				</div>
			</div>
		</div>
		<?php 
		$hidden = ( 1 == $format ? '' : ' wbw-hidden' );
		?>
		<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="format" data-select-value="1">
			<div class="wbw-settings-label col-2"><?php esc_html_e('Input data', 'ai-copilot-content-generator'); ?></div>
			<div class="wbw-settings-fields col-10">
				<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter training data as pairs of prompts and completions. Each row will be used as an input-output example during fine-tuning.', 'ai-copilot-content-generator'); ?>">
				<button id="waicAddData" class="wbw-button wbw-button-small m-0" type="button"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
				<button id="waicDeleteData" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Delete', 'ai-copilot-content-generator'); ?></button>
			</div>
		</div>
		<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="format" data-select-value="1">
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
						<?php if (!empty($data) && 1 == $format) { ?>
						<tbody>
							<?php foreach ($data as $i => $dd) { ?>
								<tr>
									<td><input type="checkbox" class="waicCheckOne" data-id="<?php echo esc_attr($dd['id']); ?>"></td>
									<td><?php echo esc_html($dd['prompt']); ?></td>
									<td><?php echo esc_html($dd['completion']); ?></td>
								</tr>
							<?php } ?>
						</tbody>
					<?php } ?>
					</table>
				</div>
			</div>
			<?php 
				WaicHtml::hidden('data', array('value' => '', 'attrs' => 'id="waicDataInput"'));
				WaicHtml::hidden('del_ids', array('value' => '', 'attrs' => 'id="waicDataDeleteIds"'));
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
		<?php if (!$props['read_only']) { ?>
		<div class="wbw-settings-form row">
			<div class="col-12">
				<button class="wbw-button wbw-button-form wbw-button-main" id="waicSaveDataset">
					<?php esc_html_e('Save dataset', 'ai-copilot-content-generator'); ?>
				</button>
				<button class="wbw-button wbw-button-form wbw-button-minor wbw-button-back"><?php esc_html_e('Back', 'ai-copilot-content-generator'); ?></button>
			</div>
		</div>
			<?php 
			WaicHtml::hidden('ds_title', array('value' => $props['ds_title'], 'attrs' => 'id="waicDsTitle"'));
		} 
		?>
	</form>
	<?php 
		WaicHtml::hidden('', array('value' => WaicUtils::jsonEncode($props['lang']), 'attrs' => 'id="waicLangSettingsJson" class="wbw-nosave"'));
		WaicHtml::hidden('ds_id', array('value' => $props['ds_id'], 'attrs' => 'id="waicDSId"'));
	?>
	<a href="<?php echo esc_attr($this->getModule()->getTrainingUrl('', '', 'datasets')); ?>" id="waicBackLink" class="wbw-hidden"></a>
</section>
