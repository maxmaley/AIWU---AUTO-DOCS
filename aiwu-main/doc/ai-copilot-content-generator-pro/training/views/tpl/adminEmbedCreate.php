<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$embed = $props['embed'];
$params = WaicUtils::getArrayValue($embed, 'params', array(), 2);
$models = $props['base_models'];
$isNew = empty($props['tr_id']);
//$settings = $props['settings'];
$emTitle = WaicUtils::getArrayValue($embed, 'title');
?>
<section class="wbw-body-options">
	<div id="waicEditNameDialog" class="wbw-hidden" title="<?php esc_attr_e('Enter a title for this embedding', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-fields">
			<?php 
				WaicHtml::text('', array(
					'value' => $emTitle,
					'attrs' => 'id="waicNewName"',
				));
				?>
		</div>
	</div>
	<form id="waicEmbedForm" class="waic-embed-content">
		<section class="wbw-body-options">
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset selection', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select one or more datasets to generate embeddings from. Only "Raw Text" type datasets are supported.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectlist('datasets', array(
							'options' => $props['datasets'],
							'value' => $props['em_datasets'],
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Base model', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the embedding model to use. Newer models like text-embedding-3-small and text-embedding-3-large offer better performance and support up to 8191 tokens. Legacy models like text-embedding-ada-002 are still available but less efficient.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectbox('model', array(
							'options' => $models,
							'value' => WaicUtils::getArrayValue($embed, 'model'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Chunk Size', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Defines how many tokens each chunk will contain. Larger chunks preserve more context but reduce search precision.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::number('chunk', array(
							'value' => WaicUtils::getArrayValue($params, 'chunk', 512, 1),
							'max' => '8191',
							'min' => '50',
							'attrs' => 'class="wbw-small-field"',
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Chunk Overlap', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Sets how many tokens will overlap between consecutive chunks. Helps maintain context between them.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::number('overlap', array(
							'value' => WaicUtils::getArrayValue($params, 'overlap', 50, 1),
							'min' => '0',
							'attrs' => 'class="wbw-small-field"',
						));
						?>
					</div>
				</div>
			</div>
<?php 
$vector = WaicUtils::getArrayValue($params, 'vector', 'pinecone');
?>
			<div class="wbw-settings-form row">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Vector DB', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select where the embeddings will be stored. This determines where searches will be performed during retrieval.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::selectbox('vector', array(
							'options' => $props['vectors'],
							'value' => $vector,
						));
						?>
						<button id="waicTestConnection" class="wbw-button wbw-button-small"><?php esc_html_e('Test Connection', 'ai-copilot-content-generator'); ?></button>
					</div>
				</div>
			</div>
<?php 
$pinecone = WaicUtils::getArrayValue($params, 'pinecone', array(), 2);
?>
			<div class="wbw-settings-form row<?php echo ( 'pinecone' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="pinecone">
				<div class="wbw-settings-label col-2"><?php esc_html_e('API Key', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Your Pinecone API key. You can find it in your Pinecone account.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('pinecone[api_key]', array(
							'value' => WaicUtils::getArrayValue($pinecone, 'api_key'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row<?php echo ( 'pinecone' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="pinecone">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Index HOST', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('A unique index host for the Pinecone index to store your vectors.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('pinecone[index_host]', array(
							'value' => WaicUtils::getArrayValue($pinecone, 'index_host'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row<?php echo ( 'pinecone' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="pinecone">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Namespace', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Optional. Used to segment data within the same index.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('pinecone[namespace]', array(
							'value' => WaicUtils::getArrayValue($pinecone, 'namespace'),
						));
						?>
					</div>
				</div>
			</div>
<?php 
$qdrant4 = WaicUtils::getArrayValue($params, 'qdrant4', array(), 2);
?>
			<div class="wbw-settings-form row<?php echo ( 'qdrant4' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="qdrant4">
				<div class="wbw-settings-label col-2"><?php esc_html_e('API Key', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Optional. Required if your instance is protected.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('qdrant4[api_key]', array(
							'value' => WaicUtils::getArrayValue($qdrant4, 'api_key'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row<?php echo ( 'qdrant4' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="qdrant4">
				<div class="wbw-settings-label col-2"><?php esc_html_e('API URL', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('The base URL of your Qdrant instance.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('qdrant4[api_url]', array(
							'value' => WaicUtils::getArrayValue($qdrant4, 'api_url'),
						));
						?>
					</div>
				</div>
			</div>
			<div class="wbw-settings-form row<?php echo ( 'qdrant4' == $vector ? '' : ' wbw-hidden' ); ?>" data-parent-select="vector" data-select-value="qdrant4">
				<div class="wbw-settings-label col-2"><?php esc_html_e('Collection Name', 'ai-copilot-content-generator'); ?></div>
				<div class="wbw-settings-fields col-10">
					<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Name of the Qdrant collection to store your embedding vectors.', 'ai-copilot-content-generator'); ?>">
					<div class="wbw-settings-field">
					<?php 
						WaicHtml::text('qdrant4[collection]', array(
							'value' => WaicUtils::getArrayValue($qdrant4, 'collection'),
						));
						?>
					</div>
				</div>
			</div>

		</section>
		<div class="wbw-settings-form row">
			<div class="col-12">
			<?php if (!$props['read_only']) { ?>
				<button class="wbw-button wbw-button-form wbw-button-main" id="waicSaveEmbed">
					<?php echo esc_html__('Create Embedding', 'ai-copilot-content-generator'); ?>
				</button>
			<?php } ?>
			<?php if (!empty($props['task_link'])) { ?>
				<button class="wbw-button wbw-button-form wbw-button-main" id="waicViewEmbed">
					<?php echo esc_html__('View', 'ai-copilot-content-generator'); ?>
				</button>
				<a href="<?php echo esc_url($props['task_link']); ?>" id="waicViewLink" class="wbw-hidden"></a>
			<?php } ?>
				<button class="wbw-button wbw-button-form wbw-button-minor wbw-button-back"><?php esc_html_e('Back', 'ai-copilot-content-generator'); ?></button>
			</div>
		</div>
			<?php 
			WaicHtml::hidden('em_title', array('value' => $emTitle, 'attrs' => 'id="waicEmTitle"'));
			?>
	</form>
	<?php 
		WaicHtml::hidden('', array('value' => WaicUtils::jsonEncode($props['lang']), 'attrs' => 'id="waicLangSettingsJson" class="wbw-nosave"'));
		WaicHtml::hidden('em_id', array('value' => $props['tr_id'], 'attrs' => 'id="waicEmId"'));
	?>
	<a href="<?php echo esc_url($this->getModule()->getTrainingUrl('', '', 'embeds')); ?>" id="waicBackLink" class="wbw-hidden"></a>
</section>
