<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$model = $props['model'];
$models = $props['base_models'];
$isNew = empty($props['tr_id']);
//$settings = $props['settings'];
$ftTitle = WaicUtils::getArrayValue($model, 'title');
?>
<section class="wbw-body-options">
	<div id="waicEditNameDialog" class="wbw-hidden" title="<?php esc_attr_e('Enter a title for this model', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-fields">
			<?php 
				WaicHtml::text('', array(
					'value' => $ftTitle,
					'attrs' => 'id="waicNewName"',
				));
				?>
		</div>
	</div>
	<form id="waicModelForm" class="waic-model-content">
		<section class="wbw-body-options">
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Base model', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose which OpenAI model to use as the starting point for training.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectbox('model', array(
							'options' => $models,
							'value' => WaicUtils::getArrayValue($model, 'model'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset selection', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select one or more structured datasets containing prompt-completion pairs.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectlist('datasets', array(
							'options' => $props['datasets'],
							'value' => $props['ft_datasets'],
						));
						?>
					</div>
				</div>
			</div>
		</section>
		<?php if (!$props['read_only']) { ?>
		<div class="wbw-settings-form row">
			<div class="col-12">
				<button class="wbw-button wbw-button-form wbw-button-main" id="waicSaveModel">
					<?php echo ( $isNew ? esc_html__('Create model', 'ai-copilot-content-generator') : esc_html__('Retrain model', 'ai-copilot-content-generator') ); ?>
				</button>
				<button class="wbw-button wbw-button-form wbw-button-minor wbw-button-back"><?php esc_html_e('Back', 'ai-copilot-content-generator'); ?></button>
			</div>
		</div>
			<?php 
			WaicHtml::hidden('ft_title', array('value' => $ftTitle, 'attrs' => 'id="waicFtTitle"'));
		} 
		?>
	</form>
	<?php 
		WaicHtml::hidden('', array('value' => WaicUtils::jsonEncode($props['lang']), 'attrs' => 'id="waicLangSettingsJson" class="wbw-nosave"'));
		WaicHtml::hidden('ft_id', array('value' => $props['tr_id'], 'attrs' => 'id="waicFTId"'));
	?>
	<a href="<?php echo esc_attr($this->getModule()->getTrainingUrl('', '', 'models')); ?>" id="waicBackLink" class="wbw-hidden"></a>
</section>
