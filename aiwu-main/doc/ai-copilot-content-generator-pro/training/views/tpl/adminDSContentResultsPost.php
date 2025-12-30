<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$props = $this->props;
$task = $props['task'];
$data = $props['post'];

$results = '';
if (is_array($data['results'])) {
	if (empty($data['format'])) {
		foreach ($data['results'] as $result) {
			if (is_array($result)) {
				if (!empty($result[0])) {
					$results .= '<div class="waic-flex-child mb-3">' . $result[0] . '</div>';
				} 
			} else {
				$results .= '<div class="waic-flex-child mb-3"><b>ERROR: </b>' . $result . '</div>';
			}
		}
	} else {
		foreach ($data['results'] as $result) {
			if (is_array($result)) {
				if (!empty($result[0]) && !empty($result[1])) {
					$results .= '<div class="waic-flex-child"><b>Prompt: </b>' . $result[0] . '</div>';
					$results .= '<div class="waic-flex-child mb-3"><b>Completion: </b>' . $result[1] . '</div>';
				}
			} else {
				$results .= '<div class="waic-flex-child mb-3"><b>ERROR: </b>' . $result . '</div>';
			}
		}
	}
}

?>
<div class="waic-post-results" data-post="<?php echo esc_attr($data['id']); ?>" data-post-status="<?php echo esc_attr($data['status']); ?>" data-can-publish="<?php echo $data['can_publish'] ? 1 : 0; ?>" data-can-update="<?php echo $data['can_update'] ? 1 : 0; ?>">
<div class="wbw-settings-form wbw-settings-top row waic-field-block wbw-fullwidth-max" data-block="results">
	<div class="wbw-settings-fields col-12">
		<i class="fa fa-refresh wbw-refresh-button waic-invisible"></i>
		<div class="wbw-settings-field waic-log-inner">
		<?php echo wp_kses_post($results); ?>
		</div>
	</div>
</div>

</div>