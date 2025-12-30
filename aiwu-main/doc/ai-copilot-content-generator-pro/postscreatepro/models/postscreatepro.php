<?php
WaicFrame::_()->getModule('postscreate')->getModel('postscreate');
class WaicPostscreateproModel extends WaicPostscreateModel {

	public function getBulkResultsList( $params, $feature = '', $param = false ) {
		$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$orderBy = 'id';
		$sortOrder = ( 'postsrss' == $feature ? 'DESC' : 'ASC' );
		
		$this->setWhere(array('task_id' => $taskId));

		// Get total pages count for current request
		$totalCount = $this->getCount(array('clear' => array('selectFields')));
		if ($length > 0) {
			if ($start >= $totalCount) {
				$start = 0;
			}
			$this->setLimit($start . ', ' . $length);
		}

		$this->setOrderBy($orderBy)->setSortOrder($sortOrder);
		$data = $this->getFromTbl();
		
		if (empty($data)) {
			$data = array();
		} else {
			$frame = WaicFrame::_();
			if (!empty($feature) && ( 'postscreate' != $feature ) && $frame->moduleExists($feature)) {
				$data = $frame->getModule($feature)->getModel()->prepareBulkResultsForTbl($data, $param);
			} else {
				$data = $this->prepareBulkResultsForTbl($data);
			}
		}
		return array(
			'data' => $data,
			'total' => $totalCount,
		);
	}
	
	public function prepareBulkResultsForTbl( $posts ) {
		$rows = array();
		$loading = esc_html__('Loading...', 'ai-copilot-content-generator');
		$error = esc_html__('Error', 'ai-copilot-content-generator');
		$preview = esc_html__('preview', 'ai-copilot-content-generator');
		$view = esc_html__('view', 'ai-copilot-content-generator');

		$statuses = $this->getStatuses();
		foreach ($posts as $post) {
			$id = $post['id'];
			$status = $post['status'];
			$params = WaicUtils::jsonDecode($post['params']);
			$results = WaicUtils::jsonDecode($post['results']);
			$title = WaicUtils::getArrayValue($results, 'title');
			$postId = $post['post_id'];
			$rows[] = array(
				'<input type="checkbox" class="waicCheckOne" data-post="' . esc_attr($id) . '">',
				htmlspecialchars_decode(WaicUtils::getArrayValue($params, 'topic')),
				htmlspecialchars_decode(WaicUtils::getArrayValue($params, 'keywords')),
				'<div class="waic-results-' . $title['s'] . '">' . ( empty($title['s']) ? $loading : ( 2 == $title['s'] ? WaicUtils::getArrayValue($title, 'm', $error) : htmlspecialchars_decode(WaicUtils::getArrayValue($title, 'r', $loading)) ) ) . '</div>',
				'<a href="#" class="waic-result-preview" data-post="' . esc_attr($id) . '" data-post-status="' . esc_attr($status) . '" data-can-publish="' . ( $this->canPostPublish($status) ? 1 : 0 ) . '">' . $preview . '</a>',
				empty($statuses[$status]) ? '' : $statuses[$status],
				empty($postId) ? '' : '<a href="' . esc_url(get_post_permalink($postId)) . '" target="_blank" class="waic-post-link">' . esc_html($view) . '</a>',
			);
		}
		return $rows;
	}
}
