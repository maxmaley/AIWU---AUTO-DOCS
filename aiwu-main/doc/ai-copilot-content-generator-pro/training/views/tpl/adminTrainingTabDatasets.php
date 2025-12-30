<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
?>
<section class="wbw-body-datasets">
	<div class="wbw-table-list mt-3">
		<table id="waicDatasetsList">
			<thead>
				<tr>
					<th><input type="checkbox" class="waicCheckAll"></th>
					<th><?php esc_html_e('ID', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Name', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Source', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Type', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Tokens', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Status', 'ai-copilot-content-generator'); ?></th>
					<th><?php esc_html_e('Used In', 'ai-copilot-content-generator'); ?></th>
				</tr>
			</thead>
		</table>
	</div>
	<a href="<?php echo esc_attr($this->getModule()->getTrainingUrl('ds')); ?>" id="waicDatasetCreate" class="wbw-hidden"></a>
	<div class="wbw-clear"></div>
</section>

