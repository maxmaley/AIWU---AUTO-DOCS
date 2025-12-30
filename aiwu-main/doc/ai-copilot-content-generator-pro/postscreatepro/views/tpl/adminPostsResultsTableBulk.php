<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
//$task = $props['task'];
//$results = $props['results'];
/*$pcData = $props['pc_data'];
$results = $pcData['results'];
$fields = $props['fields'];*/
?>
<div class="waic-table-results wbw-table-list">
	<table id="waicPostsResultsBulk" data-mod="postscreatepro" data-action="getPostsResultsBulk" data-feature="postscreate">
		<thead>
			<tr>
				<th><input type="checkbox" class="waicCheckAll"></th>
				<th><?php esc_html_e('Topic', 'ai-copilot-content-generator'); ?></th>
				<th><?php esc_html_e('Keywords', 'ai-copilot-content-generator'); ?></th>
				<th><?php esc_html_e('Title', 'ai-copilot-content-generator'); ?></th>
				<th><?php esc_html_e('Results', 'ai-copilot-content-generator'); ?></th>
				<th><?php esc_html_e('Status', 'ai-copilot-content-generator'); ?></th>
				<th><?php esc_html_e('Post', 'ai-copilot-content-generator'); ?></th>
			</tr>
		</thead>
	</table>
</div>
<div id="waicPostResultsDialog" class="wbw-hidden" title="<?php esc_attr_e('Article preview', 'ai-copilot-content-generator'); ?>">
	<div class="waic-results-popup">
		<div class="waic-post-results">
		</div>
	</div>
</div>