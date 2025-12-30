<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$sources = $props['sources'];
//$common = WaicUtils::getArrayValue($props['settings'], 'common', array(), 2);
$source = WaicUtils::getArrayValue($props['settings'], 'source', 0);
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
		<section class="wbw-body-options">
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Source', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the source of your dataset. You can upload a file, enter text manually, or generate data from your site content. Upload, write or extract data to train your AI.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectbox('source', array(
							'options' => $sources,
							'value' => $source,
						));
						?>
					</div>
				</div>
			</div>
		</section>
		<?php foreach ($sources as $key => $n) { ?>
			<section class="wbw-section-options <?php echo ( $key == $source ? '' : ' wbw-hidden' ); ?>" data-parent-select="source" data-select-value="<?php echo esc_attr($key); ?>">
				<?php include_once 'adminDatasetCreateTab' . $key . '.php'; ?>
				<div class="wbw-clear"></div>
			</section>
		<?php } ?>
		<?php if (!$props['read_only']) { ?>
		<div class="wbw-settings-form row">
			<div class="col-12">
				<button class="wbw-button wbw-button-form wbw-button-main" id="waicSaveDataset">
					<?php esc_html_e('Create dataset', 'ai-copilot-content-generator'); ?>
				</button>
				<button class="wbw-button wbw-button-form wbw-button-minor wbw-button-back"><?php esc_html_e('Back', 'ai-copilot-content-generator'); ?></button>
			</div>
		</div>
			<?php 
			WaicHtml::hidden('ds_title', array('value' => $props['ds_title'], 'attrs' => 'id="waicDsTitle"'));
		} 
		?>
	</form>
	<form id="waicUploadForm" class="waic-hidden waic-dataset-upload" method="POST" enctype="multipart/form-data">  
		<input type="file" accept=".txt, .csv, .json" name="trainingfile">  
	</form>
	<?php 
		WaicHtml::hidden('', array('value' => WaicUtils::jsonEncode($props['lang']), 'attrs' => 'id="waicLangSettingsJson" class="wbw-nosave"'));
		WaicHtml::hidden('ds_id', array('value' => $props['ds_id'], 'attrs' => 'id="waicDSId"'));
	?>
	<a href="<?php echo esc_attr($this->getModule()->getTrainingUrl('', '', 'datasets')); ?>" id="waicBackLink" class="wbw-hidden"></a>
</section>
