<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;

$common = WaicUtils::getArrayValue($props['settings'], 'common', array(), 2);
$bulk = WaicUtils::getArrayValue($props['settings'], 'bulk', array(), 2);
$topics = WaicUtils::getArrayValue($bulk, 'topics', array(), 2);
$hidden = ( 'single' == WaicUtils::getArrayValue($common, 'mode', 'single') ? ' wbw-hidden' : '' );
?>
	<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="common[mode]" data-select-value="bulk">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Topic & Keywords', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10">
			<img src="<?php echo esc_url(WAIC_IMG_PATH . '/info.png'); ?>" class="wbw-tooltip" title="<?php esc_html_e('Enter the main subject or theme for the articles. This will guide the generation of relevant content. Keywords: Provide keywords separated by commas to be incorporated into the articles, enhancing SEO and ensuring topic relevance.', 'ai-copilot-content-generator'); ?>">
			<button id="waicAddTopics" class="wbw-button wbw-button-small m-0" type="button"><?php esc_html_e('Bulk add data', 'ai-copilot-content-generator'); ?></button>
			<button id="waicDeleteTopics" class="wbw-button wbw-button-small" type="button"><?php esc_html_e('Delete', 'ai-copilot-content-generator'); ?></button>
		</div>
	</div>
	<div class="wbw-settings-form row<?php echo esc_attr($hidden); ?>" data-parent-select="common[mode]" data-select-value="bulk">
		<div class="waic-table-data col-12">
			<div class="wbw-table-list">
				<table id="waicTopicKeywordsList">
					<thead>
						<tr>
							<th><input type="checkbox" class="waicCheckAll"></th>
							<th><?php esc_html_e('Topic', 'ai-copilot-content-generator'); ?></th>
							<th><?php esc_html_e('Keywords', 'ai-copilot-content-generator'); ?></th>
						</tr>
					</thead>
					<?php if (!empty($topics)) { ?>
						<tbody>
							<?php foreach ($topics as $data) { ?>
								<tr>
									<td><input type="checkbox" class="waicCheckOne"></td>
								<?php if (count($data) == 2) { ?>
									<td><?php echo esc_html($data[0]); ?></td>
									<td><?php echo esc_html($data[1]); ?></td>
								<?php } ?>
								</tr>
							<?php } ?>
						</tbody>
					<?php } ?>
				</table>
			</div>
		</div>
		<?php 
			WaicHtml::hidden('bulk[topics]', array('value' => '', 'attrs' => 'id="waicBulkTopics"'));
		?>
	</div>
	<div id="waicTopicListDialog" class="wbw-hidden" title="<?php esc_attr_e('Set Topic & Keywords list', 'ai-copilot-content-generator'); ?>">
		<div class="wbw-settings-form"><?php esc_html_e('Enter Topic & Keywords of each post on a new line. Separate the Topic and Keywords with a colon. Specify the list of keywords separated by commas like this:', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-form"><?php esc_html_e('website builder: website development tools, online builder, drag and drop editor', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields">
		<?php 
			WaicHtml::textarea('', array(
				'value' => '',
				'attrs' => 'id="waicTopicList" class="wbw-fullwidth"',
				'rows' => 10,
			));
			?>
		</div>
	</div>