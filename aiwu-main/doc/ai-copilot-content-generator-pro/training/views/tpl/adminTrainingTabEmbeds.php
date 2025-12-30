<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
?>
<section class="wbw-body-embeds">
	<div class="wbw-table-list mt-3">
		<table id="waicEmbedsList">
			<thead>
				<tr>
					<th><input type="checkbox" class="waicCheckAll"></th>
					<th><?php esc_html_e('ID', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Name', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Model', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Datasets', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Chunks', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Vector DB', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Status', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Date', 'ai-copilot-content-generator'); ?></th>
				</tr>
			</thead>
		</table>
	</div>
	<a href="<?php echo esc_attr($this->getModule()->getTrainingUrl('em')); ?>" id="waicEmbedCreate" class="wbw-hidden"></a>
	<div class="wbw-clear"></div>
</section>
