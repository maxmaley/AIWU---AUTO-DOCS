<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$common = WaicUtils::getArrayValue($props['settings'], 'common', array(), 2);
$rss = WaicUtils::getArrayValue($props['settings'], 'rss', array(), 2);

$selectedFields = WaicUtils::getArrayValue($props['settings'], 'fields', array(), 2);
$selectedSocials = WaicUtils::getArrayValue($props['settings'], 'socials', array(), 2);
$fields = $props['fields'];
$tplPath = $props['tpl_path'];
$modes = array(
	'new' => __('Only New Posts', 'ai-copilot-content-generator'),
	'all' => __('All Posts', 'ai-copilot-content-generator'),
	'one' => __('One-Time', 'ai-copilot-content-generator'),
);
$perCicle = array(
	'all' => __('All New', 'ai-copilot-content-generator'),
	'max' => __('All New, Up to', 'ai-copilot-content-generator'),
);
$publishes = array(
	'no' => __('Do not publish', 'ai-copilot-content-generator'),
	'now' => __('Publish instantly', 'ai-copilot-content-generator'),
);
$socials = $props['socials'];
?>
<section class="wbw-body-options">
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('RSS feed URL', 'ai-copilot-content-generator'); ?> <sup>*</sup></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter a link to a valid RSS', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::text('rss[url]', array(
					'value' => WaicUtils::getArrayValue($rss, 'url', ''),
					'attrs' => 'id="waicRssUrl"',
				));
				?>
			</div>
			<button id="waicCheckRssUrl" class="wbw-button wbw-button-small"><?php esc_html_e('Check', 'ai-copilot-content-generator'); ?></button>
			<a class="wbw-hidden" id="waicCheckRssUrlLink" target="_blank" href="#"></a>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Get origin article', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('By default, the news description from feed rss will be used as the article body. If this option is enabled, an attempt will be made to retrieve the original text of the article using the specified link.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::checkbox('rss[get_orig]', array(
					'checked' => WaicUtils::getArrayValue($rss, 'get_orig', 0),
				));
				?>
			</div>
		</div>
	</div>
<?php 
$gMode = WaicUtils::getArrayValue($rss, 'mode', 'new');
$hidden = ( 'one' == $gMode ? ' wbw-hidden' : '' );
?>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Update Mode', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select which posts to process: "Only New Posts" for updates after setup, "All Posts" to process everything in the feed, or "One-Time" to process current posts only, with no further updates.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('rss[mode]', array(
					'options' => $modes,
					'value' => $gMode,
					'attrs' => 'id="waicTaskMode"',
				));
				?>
			</div>
		</div>
	</div>
	<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="rss[mode]" data-select-value="new all"">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Frequency', 'ai-copilot-content-generator'); ?> <sup>*</sup></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Set how often the system should check the RSS feed for new posts. This determines the frequency of new blog articles.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<label class="wbw-settings-before"><?php esc_html_e('Every', 'ai-copilot-content-generator'); ?></label>
			<?php 
				WaicHtml::number('rss[frequency]', array(
					'value' => WaicUtils::getArrayValue($rss, 'frequency', '120'),
					'attrs' => 'class="wbw-small-field"',
				));
				?>
			<label class="wbw-settings-after"><?php esc_html_e('minutes', 'ai-copilot-content-generator'); ?></label>
			</div>
		</div>
	</div>
<?php 
$cntPosts = WaicUtils::getArrayValue($rss, 'posts', 'all');
$shidden = ( 'all' == $cntPosts ? ' wbw-hidden' : '' );
?>
	<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="rss[mode]" data-select-value="new all">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Posts Per Cycle', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Choose the number of new posts to process per update cycle. You can limit it to just the latest post or process all new posts found.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('rss[posts]', array(
					'options' => $perCicle,
					'value' => $cntPosts,
				));
				WaicHtml::number('rss[cnt]', array(
					'value' => WaicUtils::getArrayValue($rss, 'cnt', '5'),
					'attrs' => 'class="wbw-settings-field wbw-field-between' . esc_attr($shidden) . '" data-parent-select="rss[posts]" data-select-value="max"',
				));
				?>
			</div>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Publishing Status', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select whether to publish articles automatically or save them as drafts for review. Note: Content is generated by AI and may require edits to ensure accuracy.', 'ai-copilot-content-generator'); ?>">
			<div class="wbw-settings-field">
			<?php 
				WaicHtml::selectbox('rss[publish]', array(
					'options' => $publishes,
					'value' => WaicUtils::getArrayValue($rss, 'publish', ''),
				));
				?>
			</div>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Additional prompt', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Provide any extra information or context to guide the content generation for the entire article. This prompt applies to the entire article, including all selected fields. If you want to specify an additional prompt for a specific field, you can do so below in the Article Fields section under the necessary field.', 'ai-copilot-content-generator'); ?>">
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
	<div class="wbw-settings-form row wbw-group-title">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Article fields', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the specific fields you want to be generated for your article. Use the dropdown menu to choose a desired field and click "Add" to include it in your article setup. Once added, you can customize the generation parameters for each selected field, ensuring your article meets your specific requirements.', 'ai-copilot-content-generator'); ?>">
			<select class="wbw-small-field" id="waicFieldsForAdd">
			<?php 
			foreach ($fields as $key => $data) { 
				if (!empty($data['hidden'])) {
					continue;
				} else if ('custom' == $key) {
					?>
					<optgroup label="<?php echo esc_attr($data['label']); ?>">
					<?php foreach ($data['taxonomies'] as $slug => $label) { ?>
						<option value="custom-<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
					<?php } ?>
					</optgroup>
				<?php } else if (empty($data['results'])) { ?>
					<option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($data['label']); ?></option>
				<?php } ?>
			<?php } ?>
			</select>
			
			<?php 
				/*WaicHtml::selectbox('', array(
					'options' => $fieldsList,
					//'value' => WaicUtils::getArrayValue($options, 'model', $defaults['model']),
					'attrs' => 'class="wbw-small-field" id="waicFieldsForAdd"',
				));*/
			?>
			<button id="waicAddField" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-sections-list col-12">
		<?php 
		foreach ($fields as $key => $data) { 
			if (!empty($data['hidden']) || 'custom' == $key || !empty($data['results'])) {
				continue;
			}
			$hidden = !$data['required'] && !isset($selectedFields[$key]) ? ' wbw-hidden' : '';
			?>
			<div class="wbw-section<?php echo esc_attr($hidden); ?>" data-field="<?php echo esc_attr($key); ?>" data-required="<?php echo $data['required'] ? 1 : 0; ?>">
				<div class="wbw-section-header">
					<div class="wbw-section-title"><?php echo esc_html($data['label']); ?></div>
					<div class="wbw-section-action">
						<a href="#" class="wbw-section-toggle"><i class="fa fa-chevron-down"></i></a>
						<a href="#" class="wbw-section-remove<?php echo $data['required'] ? ' disabled' : ''; ?>"><i class="fa fa-close"></i></a>
					</div>
				</div>
				<div class="wbw-section-options wbw-hidden">
					<?php 
						$fileName = 'adminFieldOptions' . waicStrFirstUp($key) . '.php';
						include_once file_exists(stream_resolve_include_path($fileName)) ? $fileName : $tplPath . $fileName; 
					?>
				</div>
			</div>
		<?php } ?>
		<?php 
		if (isset($fields['custom'])) {
			//var_dump($fields['custom']);
			$selectedCustom = WaicUtils::getArrayValue($selectedFields, 'custom', array(), 2);
			foreach ($fields['custom']['taxonomies'] as $customSlug => $label) { 
				$this->props['custom_slug'] = $customSlug;
				$hidden = !isset($selectedCustom[$customSlug]) ? ' wbw-hidden' : '';
				?>
			<div class="wbw-section<?php echo esc_attr($hidden); ?>" data-field="<?php echo esc_attr('custom-' . $customSlug); ?>" data-required="0">
				<div class="wbw-section-header">
					<div class="wbw-section-title"><?php echo esc_html($label); ?></div>
					<div class="wbw-section-action">
						<a href="#" class="wbw-section-toggle"><i class="fa fa-chevron-down"></i></a>
						<a href="#" class="wbw-section-remove"><i class="fa fa-close"></i></a>
					</div>
				</div>
				<div class="wbw-section-options wbw-hidden">
					<?php include $tplPath . 'adminFieldOptionsCustom.php'; ?>
				</div>
			</div>
			<?php } ?>
		<?php } ?>
		</div>
	</div>
	<div class="wbw-settings-form row wbw-group-title">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Social Media', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Select the specific Social Medias you want to be generated posts about your new articles. Use the dropdown menu to choose a desired Social Media and click "Add". Once added, you can customize the generation parameters for each selected Social Media, ensuring your post meets your specific requirements.', 'ai-copilot-content-generator'); ?>">
			<select name="" class="wbw-small-field" id="waicSocialsForAdd">
			<?php foreach ($socials as $key => $data) { ?>
					<option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($data['label']); ?></option>
			<?php } ?>
			</select>
			<button id="waicAddSocial" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Add', 'ai-copilot-content-generator'); ?></button>
		</div>
	</div>
	<div class="wbw-settings-form row">
		<div class="wbw-sections-list col-12">
		<?php 
		foreach ($socials as $key => $data) { 
			$hidden = !$data['required'] && !isset($selectedSocials[$key]) ? ' wbw-hidden' : '';
			?>
			<div class="wbw-section<?php echo esc_attr($hidden); ?>" data-field="<?php echo esc_attr($key); ?>" data-required="<?php echo $data['required'] ? 1 : 0; ?>">
				<div class="wbw-section-header">
					<div class="wbw-section-title"><?php echo esc_html($data['label']); ?></div>
					<div class="wbw-section-action">
						<a href="#" class="wbw-section-toggle"><i class="fa fa-chevron-down"></i></a>
						<a href="#" class="wbw-section-remove<?php echo $data['required'] ? ' disabled' : ''; ?>"><i class="fa fa-close"></i></a>
					</div>
				</div>
				<div class="wbw-section-options wbw-hidden">
					<?php 
						include_once 'adminSocialOptions' . waicStrFirstUp($key) . '.php'; 
					?>
				</div>
			</div>
		<?php } ?>
		</div>
	</div>
</section>