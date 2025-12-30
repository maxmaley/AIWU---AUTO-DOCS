<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$task = $props['task'];
//$results = $props['results'];
$pcData = $props['pc_data'];
$results = $pcData['results'];
$data = WaicUtils::getArrayValue($results, 'paragraph', array(), 2);
$paragrafs = WaicUtils::getArrayValue($data, 'r', array(), 2);//$data['r'];
$isOne = count($paragrafs) <= 1;
$isGenerated = ( 3 == $pcData['status'] || 4 == $pcData['status'] );
$body = $isGenerated ? $props['body'] : $props['loading_text'];
$err = '';
if ($isOne) {
	$canRefresh = !empty($data['s']) && $isGenerated;
	if (!empty($paragrafs[1]) && 2 == $paragrafs[1]['s']) {
		$data['s'] = 2;
		$err = WaicUtils::getArrayValue($paragrafs[1], 'm', $props['error_text']);
	}
} else {
	$refresh = array();
	foreach ($paragrafs as $n => $b) {
		if (!empty($b['s'])) {
			$refresh[$n] = $props['section_text'] . ' ' . $n;
		}
		if (2 == $b['s']) {
			$data['s'] = 2;
			$err = WaicUtils::getArrayValue($b, 'm', $props['error_text']);
		}
	}
	$canRefresh = !empty($refresh) && $isGenerated;
	if ($canRefresh) {
		$refresh['all'] = __('All paragraphs', 'ai-copilot-content-generator');
	}
	
}

?>
<div class="waic-post-results" data-post="<?php echo esc_attr($pcData['id']); ?>" data-post-status="<?php echo esc_attr($pcData['status']); ?>" data-can-publish="<?php echo $pcData['can_publish'] ? 1 : 0; ?>" data-can-update="<?php echo $pcData['can_update'] ? 1 : 0; ?>">
	<div class="wbw-settings-form wbw-settings-top row waic-field-block" data-block="paragraph">
		<div class="wbw-settings-label col-2"><?php esc_html_e('Body', 'ai-copilot-content-generator'); ?></div>
		<div class="wbw-settings-fields col-10" id="waicResultsBodyWrapper">
			<i class="fa fa-refresh wbw-refresh-button<?php echo esc_attr($canRefresh ? '' : ' waic-invisible'); ?>"></i>
			<div class="wbw-settings-wrap wbw-fullwidth">
			<?php if ($canRefresh && !empty($refresh)) { ?>
				<div class="wbw-settings-field">
				<?php
					WaicHtml::selectbox('paragraph', array(
						'options' => $refresh,
						'attrs' => 'class="waic-refresh-data wbw-small-field"',
					));
				?>
				</div>
			<?php } ?>
				<div class="wbw-settings-field">
					<div class="waic-results-body">
						<div>
							<div class="waic-results-section-body2 waic-results-<?php echo esc_attr($data['s']); ?>">
								<?php echo wp_kses_post(empty($data['s']) ? $props['loading_text'] : ( 2 == $data['s'] ? $err : htmlspecialchars_decode($body, ENT_QUOTES) )); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>