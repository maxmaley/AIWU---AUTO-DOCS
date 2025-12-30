<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//$props = $this->props;
$formats = $props['formats'];
$params = WaicUtils::getArrayValue($props['settings'], 'source2', array(), 2);
$format = WaicUtils::getArrayValue($params, 'format', 0);
$tPosts = WaicUtils::getArrayValue($params, 'posts', array(), 2);
$contentTypes = $props['content_types'];
$aiModels = WaicFrame::_()->getModule('options')->getModel()->getVariations('api', 'model', 'open-ai');
?>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Dataset Type', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the format of your dataset. Use \'Raw Text\' for unstructured content or \'Prompt → Completion\' for training with input-output pairs.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectbox('source2[format]', array(
				'options' => $formats,
				'value' => $format,
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Choose content', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select content.', 'ai-copilot-content-generator'); ?>">
		<?php 
			WaicHtml::selectbox('source2[content]', array(
				'options' => $contentTypes,
				'value' => 'post',
				'attrs' => 'class="wbw-field-small" id="waicContentType"',
			));
			?>
		<button id="waicAddPosts" type="button" class="wbw-button wbw-button-small"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
		<button id="waicDeletePosts" type="button" class="wbw-button wbw-button-small m-0"><?php esc_html_e('Delete', 'ai-copilot-content-generator'); ?></button>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="waic-table-data col-12">
		<div class="wbw-table-list">
			<table id="waicPostsList">
				<thead>
					<tr>
						<th><input type="checkbox" class="waicCheckAll"></th>
						<th><?php esc_html_e('Title', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Type', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Optional extra instruction that will be added when generating content from this item.', 'ai-copilot-content-generator'); ?>"></th>
					</tr>
				</thead>
				<?php if (!empty($tPosts)) { ?>
					<tbody>
					<?php foreach ($tPosts as $tId => $prompt) { ?>
						<tr>
							<td><input type="checkbox" class="waicCheckOne" data-id="<?php echo esc_attr($tId); ?>"></td>
							<?php if (count($data) == 3) { ?>
							<td><?php echo esc_html(get_the_title($tId)); ?></td>
							<td><?php echo esc_html(WaicUtils::getArrayValue($contentTypes, get_post_type($tId))); ?></td>
								<td><input type="text" class="waic-post-topic" value="<?php echo esc_attr($prompt); ?>"></td>
							<?php } ?>
							</tr>
						<?php } ?>
					</tbody>
				<?php } ?>
			</table>
		</div>
	</div>
	<?php 
		WaicHtml::hidden('source2[posts]', array('value' => '', 'attrs' => 'id="waicPostsTopics"'));
	?>
	<div id="waicPostsListDialog" class="wbw-hidden" data-type="post" title="<?php esc_attr_e('Select posts', 'ai-copilot-content-generator'); ?>">
		<div id="waicSearchPostsFilters">
			<div class="wbw-settings-fields mb-2">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::text('post_title', array(
						'placeholder' => __('Enter title', 'ai-copilot-content-generator'),
						'attrs' => 'class="wbw-small-field"',
					));
					?>
				<?php 
					WaicHtml::selectlist('post_categories[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'category'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select categories', 'ai-copilot-content-generator')) . '"',
					));
					?>
				<?php 
					WaicHtml::selectlist('post_tags[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'post_tag'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select tags', 'ai-copilot-content-generator')) . '"',
					));
					?>
				<button id="waicFilterPosts" class="wbw-button wbw-button-small"><?php esc_html_e('Filter', 'ai-copilot-content-generator'); ?></button>
				</div>
			</div>
		</div>
		<div class="wbw-table-list waic-table-list">
			<table id="waicPostsSelect">
				<thead>
					<tr>
						<th><input type="checkbox" class="waicCheckAll"></th>
						<th><?php esc_html_e('Title', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Categories', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Tags', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Author', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Date', 'ai-copilot-content-generator'); ?></th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
	<div id="waicProductsListDialog" class="wbw-hidden" data-type="product" title="<?php esc_attr_e('Select products', 'ai-copilot-content-generator'); ?>">
		<div id="waicSearchProductsFilters">
			<div class="wbw-settings-fields mb-2">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::text('post_title', array(
						'placeholder' => __('Enter name', 'ai-copilot-content-generator'),
						'attrs' => 'class="wbw-small-field"',
					));
					WaicHtml::selectlist('post_categories[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'product_cat'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select categories', 'ai-copilot-content-generator')) . '"',
					));
					WaicHtml::selectlist('post_tags[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'product_tag'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select tags', 'ai-copilot-content-generator')) . '"',
					));
					?>
				<button id="waicFilterProducts" class="wbw-button wbw-button-small"><?php esc_html_e('Filter', 'ai-copilot-content-generator'); ?></button>
				</div>
			</div>
		</div>
		<div class="wbw-table-list waic-table-list">
			<table id="waicProductsSelect">
				<thead>
					<tr>
						<th><input type="checkbox" class="waicCheckAll"></th>
						<th><?php esc_html_e('Name', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Categories', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Tags', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Author', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Date', 'ai-copilot-content-generator'); ?></th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
	<div id="waicPagesListDialog" class="wbw-hidden" data-type="page" title="<?php esc_attr_e('Select pages', 'ai-copilot-content-generator'); ?>">
		<div id="waicSearchPagesFilters">
			<div class="wbw-settings-fields mb-2">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::text('post_title', array(
						'placeholder' => __('Enter title', 'ai-copilot-content-generator'),
						'attrs' => 'class="wbw-small-field"',
					));
					?>
				<button id="waicFilterPages" class="wbw-button wbw-button-small"><?php esc_html_e('Filter', 'ai-copilot-content-generator'); ?></button>
				</div>
			</div>
		</div>
		<div class="wbw-table-list waic-table-list">
			<table id="waicPagesSelect">
				<thead>
					<tr>
						<th><input type="checkbox" class="waicCheckAll"></th>
						<th><?php esc_html_e('Title', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Author', 'ai-copilot-content-generator'); ?></th>
						<th><?php esc_html_e('Date', 'ai-copilot-content-generator'); ?></th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Post Fields', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select which fields from WordPress posts should be used for content extraction.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectlist('source2[post_fields]', array(
				'options' => $props['post_fields'],
				'value' => WaicUtils::getArrayValue($params, 'post_fields'),
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Product Fields', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select which WooCommerce fields to include when generating the dataset (e.g. name, tags, categories, descriptions).', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::selectlist('source2[product_fields]', array(
				'options' => $props['product_fields'],
				'value' => WaicUtils::getArrayValue($params, 'product_fields'),
			));
			?>
		</div>
	</div>
</div>
<!--<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Page Selectors', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Use custom CSS selectors to extract content from specific parts of the page (e.g. .content, #main).', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::text('source2[page_selectors]', array(
				'value' => WaicUtils::getArrayValue($params, 'page_selectors'),
			));
			?>
		</div>
	</div>
</div>-->
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Open AI model', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose which OpenAI model to use as the starting point for training.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('api_model', array(
					'options' => $aiModels,
					'value' => WaicUtils::getArrayValue($params, 'api_model'),
				));
				?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Optional prompt applied to all selected items. Helps guide how the AI processes the content (e.g. summarize for developers, create FAQ, etc).', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::checkbox('source2[e_prompt]', array(
				'checked' => WaicUtils::getArrayValue($params, 'e_prompt', 0),
			));
			?>
		</div>
	</div>
</div>
<?php 
$hidden = WaicUtils::getArrayValue($params, 'e_prompt', 0) ? '' : ' wbw-hidden';
?>
<div class="wbw-settings-form wbw-settings-sub row<?php echo esc_attr($hidden); ?>" data-parent-check="source2[e_prompt]">
	<div class="wbw-settings-label col-2"></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info_leer.png'); ?>" class="wbw-tooltip">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::textarea('source2[prompt]', array(
				'value' => WaicUtils::getArrayValue($params, 'prompt', ''),
				'rows' => 4,
			));
			?>
		</div>
	</div>
</div>
<?php 
$hidden = ( 1 == $format ? ' waic-hidden' : '' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source2[format]" data-select-value2="0">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Max Length per Item', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Limits the number of tokens per content item. Helps control the size of your dataset.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::number('source2[max_length]', array(
				'value' => WaicUtils::getArrayValue($params, 'max_length', 300, 1),
			));
			?>
		</div>
	</div>
</div>
<?php 
$hidden = ( 1 == $format ? '' : ' waic-hidden' );
?>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source2[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('QA per Item', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Define how many question-answer pairs the AI should generate per content item.', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::number('source2[count_qa]', array(
				'value' => WaicUtils::getArrayValue($params, 'count_qa', 3, 1),
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source2[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Max Length Prompt', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Maximum token length for the generated prompt (question/input).', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::number('source2[max_length_prompt]', array(
				'value' => WaicUtils::getArrayValue($params, 'max_length_prompt', 100, 1),
			));
			?>
		</div>
	</div>
</div>
<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select2="source2[format]" data-select-value2="1">
	<div class="wbw-settings-label col-2"><?php esc_html_e('Max Length Completion', 'ai-copilot-content-generator'); ?></div>
	<div class="wbw-settings-fields col-10">
		<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Maximum token length for the generated completion (answer/output).', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-field">
		<?php 
			WaicHtml::number('source2[max_length_completion]', array(
				'value' => WaicUtils::getArrayValue($params, 'max_length_completion',300, 1),
			));
			?>
		</div>
	</div>
</div>