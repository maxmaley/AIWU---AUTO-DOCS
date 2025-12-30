<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$common = WaicUtils::getArrayValue($props['settings'], 'common', array(), 2);
$tPosts = WaicUtils::getArrayValue($props['settings'], 'posts', array(), 2);
$links = WaicUtils::getArrayValue($props['settings'], 'links', array(), 2);
$publishes = array(
	'no' => __('Generate draft and send for Approval', 'ai-copilot-content-generator'),
	'now' => __('Publish changes immediately', 'ai-copilot-content-generator'),
);
$modes = array(
	'one' => __('One link per each article', 'ai-copilot-content-generator'),
	'all' => __('All links to each article (max 5)', 'ai-copilot-content-generator'),
);
$places = array(
	'auto' => __('Detect automatically', 'ai-copilot-content-generator'),
	'begin' => __('At the beginning of the post', 'ai-copilot-content-generator'),
	'end' => __('At the end of the post', 'ai-copilot-content-generator'),
);

?>
<section class="wbw-body-options">
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Publishing Status', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select how the crosslinking changes will be processed. Generate draft and send for Approval: New paragraphs with links will be saved as drafts for manual review before publishing. Publish changes immediately: Automatically adds the generated paragraphs with links and publishes them directly to your site without further approval.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('common[publish]', array(
					'options' => $publishes,
					'value' => WaicUtils::getArrayValue($common, 'publish', ''),
				));
				?>
			</div>
		</div>
	</div>
<?php 
$gMode = WaicUtils::getArrayValue($common, 'type', 'one');
$hidden = ( 'one' == $gMode ? ' wbw-hidden' : '' );
?>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Mode', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the linking mode for crosslinking. One link per each article: Each article will contain one link pointing to another relevant article. This ensures minimal linking while maintaining relevance. All links to each article: Each article will contain links to up to 5 other selected articles, creating a dense and interconnected SEO structure while avoiding excessive linking.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('common[type]', array(
					'options' => $modes,
					'value' => $gMode,
					'attrs' => 'id="waicTaskMode"',
				));
				?>
			</div>
		</div>
	</div>
	<div class="wbw-settings-form wbw-settings-top row<?php echo esc_attr($hidden); ?>" data-parent-select="common[type]" data-select-value="all"">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Target links', 'ai-copilot-content-generator'); ?> </div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the URL.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-table-block">
				<table id="waicLinksList">
					<thead>
						<tr>
							<th><?php esc_html_e('Link to Insert', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the URL you want to insert into the selected articles. This will be the target link added to the content during the crosslinking process.', 'ai-copilot-content-generator'); ?>"></th>
							<th><?php esc_html_e('Keyword (Anchor)', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the keyword or phrase to be used as the anchor text for this link. We will generate a paragraph where this keyword will be seamlessly and naturally inserted as part of the content.', 'ai-copilot-content-generator'); ?>"></th>
							<th><?php esc_html_e('Paragraph Placement', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select where the generated paragraph with the link will be placed in the article. Detect automatically: The system will analyze the article and determine the most relevant location. At the beginning of the post: The paragraph will be added at the start of the article. At the end of the post: The paragraph will appear at the conclusion of the article.', 'ai-copilot-content-generator'); ?>"></th>
						</tr>
					</thead>
					<tbody>
					<?php for ($i = 0; $i <= 4; $i++) { ?>
						<tr data-num="<?php echo esc_attr($i); ?>">
							<?php $tLink = empty($links[$i]) ? array() : $links[$i]; ?>
							<td><input type="text" class="waic-link" value="<?php echo esc_attr(WaicUtils::getArrayValue($tLink, 0)); ?>"></td>
							<td><input type="text" class="waic-key" value="<?php echo esc_attr(WaicUtils::getArrayValue($tLink, 1)); ?>"></td>
							<td>
							<?php
								WaicHtml::selectbox('', array(
									'options' => $places,
									'value' => WaicUtils::getArrayValue($tLink, 2),
									'attrs' => 'class="waic-place"',
								));
							?>
						</tr>
					<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php 
			WaicHtml::hidden('links', array('value' => '', 'attrs' => 'id="waicTargetLinks"'));
		?>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Target Articles', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the articles where you want to insert links. Click the Add button to include them in the selection, or use the checkboxes to select articles and click Delete to remove them from the list.', 'ai-copilot-content-generator'); ?>">
			<button id="waicAddPosts" class="wbw-button wbw-button-small m-0" type="button"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
			<button id="waicDeletePosts" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Delete', 'ai-copilot-content-generator'); ?></button>
		</div>
	</div>
	<div class="wbw-settings-form waic-table-full row">
		<div class="waic-table-data waic-table-full col-12">
			<div class="wbw-table-list">
				<table id="waicPostsList">
					<thead>
						<tr>
							<th><input type="checkbox" class="waicCheckAll"></th>
							<th><?php esc_html_e('Title', 'ai-copilot-content-generator'); ?></th>
							<th><?php esc_html_e('Link to Insert', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the URL you want to insert into the selected articles. This will be the target link added to the content during the crosslinking process.', 'ai-copilot-content-generator'); ?>"></th>
							<th><?php esc_html_e('Keyword (Anchor)', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the keyword or phrase to be used as the anchor text for this link. We will generate a paragraph where this keyword will be seamlessly and naturally inserted as part of the content.', 'ai-copilot-content-generator'); ?>"></th>
							<th><?php esc_html_e('Paragraph Placement', 'ai-copilot-content-generator'); ?><img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select where the generated paragraph with the link will be placed in the article. Detect automatically: The system will analyze the article and determine the most relevant location. At the beginning of the post: The paragraph will be added at the start of the article. At the end of the post: The paragraph will appear at the conclusion of the article.', 'ai-copilot-content-generator'); ?>"></th>
						</tr>
					</thead>
					<?php if (!empty($tPosts)) { ?>
						<tbody>
							<?php foreach ($tPosts as $i => $data) { ?>
								<tr>
									<td><input type="checkbox" class="waicCheckOne" data-id="<?php echo esc_attr($data[0]); ?>"></td>
								<?php if (count($data) == 4) { ?>
									<td><?php echo esc_html(get_the_title($data[0])); ?></td>
									<td><input type="text" class="waic-link" value="<?php echo esc_attr($data[1]); ?>"></td>
									<td><input type="text" class="waic-key" value="<?php echo esc_attr($data[2]); ?>"></td>
									<td>
									<?php
										WaicHtml::selectbox('', array(
											'options' => $places,
											'value' => $data[3],
											'attrs' => 'class="waic-place"',
										));
									?>
									</td>
								<?php } ?>
								</tr>
							<?php } ?>
						</tbody>
					<?php } ?>
				</table>
				<div id="waicPlaceTmp" class="wbw-hidden">
					<?php
						WaicHtml::selectbox('', array(
							'options' => $places,
							'value' => 'auto',
							'attrs' => 'class="waic-place"',
						));
						?>
				</div>
			</div>
		</div>
		<?php 
			WaicHtml::hidden('posts', array('value' => '', 'attrs' => 'id="waicTargetPosts"'));
		?>
	</div>
	<div id="waicPostsListDialog" class="wbw-hidden" title="<?php esc_attr_e('Select posts', 'ai-copilot-content-generator'); ?>">
		<div id="waicSearchPostsFilters">
			<div class="wbw-settings-fields mb-2">
				<div class="wbw-settings-field">
				<?php 
					WaicHtml::text('post_title', array(
						'placeholder' => __('Enter title', 'ai-copilot-content-generator'),
						'attrs' => 'class="wbw-small-field"',
					));
					WaicHtml::selectlist('post_categories[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'category'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select categories', 'ai-copilot-content-generator')) . '"',
					));
					WaicHtml::selectlist('post_tags[]', array(
						'options' => $this->getTaxonomyHierarchy(0, '', 'post_tag'),
						'attrs' => 'class="wbw-small-field" data-placeholder="' . esc_attr(__('Select tags', 'ai-copilot-content-generator')) . '"',
					));
					?>
				<button id="waicFilterPosts" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Filter', 'ai-copilot-content-generator'); ?></button>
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
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra information or context to guide the content generation for the entire article.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::checkbox('common[e_prompt]', array(
					'checked' => WaicUtils::getArrayValue($common, 'e_prompt', 0),
				));
				?>
			</div>
		</div>
	</div>
<?php 
	$hidden = WaicUtils::getArrayValue($common, 'e_prompt', 0) ? '' : ' wbw-hidden';
?>
	<div class="wbw-settings-form wbw-settings-sub row<?php echo esc_attr($hidden); ?>" data-parent-check="common[e_prompt]">
		<div class="wbw-settings-label col-2"></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info_leer.png'); ?>" class="wbw-tooltip">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::textarea('common[prompt]', array(
					'value' => WaicUtils::getArrayValue($common, 'prompt', ''),
					'rows' => 4,
				));
				?>
			</div>
		</div>
	</div>
</section>