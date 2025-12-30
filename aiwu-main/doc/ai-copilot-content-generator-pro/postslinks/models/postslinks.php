<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicPostslinksModel extends WaicModel {
	private $_socials = null;
	private $_rssUrl = null;
	
	public function isDeleteByCancel() {
		return true;
	}
	public function canUnpublish() {
		return false;
	}
	
	public function addPostFields( $fields ) {
		$fields = array(
			'paragraph' => array(),
			'place' => array(),
		);
		return $fields;
	}
	public function searchPostsList( $params ) {
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);
		//$search = WaicUtils::getArrayValue(WaicUtils::getArrayValue($params, 'search', array(), 2), 'value');

		/*if (!empty($search)) {
			$model->addWhere(array('additionalCondition' => "title like '%" . $search . "%'"));
		}*/
		$order = WaicUtils::getArrayValue($params, 'order', array(), 2);
		$orderBy = 0;
		$sortOrder = 'DESC';
		$orders = array('id', 'id', 'title', 'feature', 'cnt', 'status', 'created', 'author');
		if (isset($order[0])) {
			$orderBy = WaicUtils::getArrayValue($order[0], 'column', $orderBy, 1);
			$sortOrder = WaicUtils::getArrayValue($order[0], 'dir', $sortOrder);
		}

		// Get total pages count for current request
		$args = array(
			'post_type' => 'post',
			'post_status' => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page' => $length,
			'offset' => $start,
			'tax_query' => array(),
		);
		$title = WaicUtils::getArrayValue($params, 'filter_title');
		if (!empty($title)) {
			$args['waic_post_title'] = $title;
			add_filter('posts_where', array($this, 'addSearchByTitle'), 10, 2 );
		}
		$categories = WaicUtils::getArrayValue($params, 'filter_categories', array(), 2);
		if (!empty($categories)) {
			$args['tax_query'][] = array(
				'taxonomy' => 'category',
				'field' => 'term_id',
				'terms' => $categories,
				'operator' => 'IN',
				'include_children' => false,
			);
		}
		$tags = WaicUtils::getArrayValue($params, 'filter_tags', array(), 2);
		if (!empty($tags)) {
			$args['tax_query'][] = array(
				'taxonomy' => 'post_tag',
				'field' => 'term_id',
				'terms' => $tags,
				'operator' => 'IN',
				'include_children' => false,
			);
		}
		if (!empty($args['tax_query'])) {
			$args['tax_query']['relation'] = 'AND'; 
		}
		//category__in
		$result = new WP_Query($args);
		//var_dump($result);
		$totalCount = 0;
		$rows = array();
		if ($result->have_posts() ) {
			$totalCount = $result->found_posts;
			foreach ($result->posts as $post) {
				$id = $post->ID;
				$authorId = $post->post_author;
				
				$rows[] = array(
					'<input type="checkbox" class="waicCheckOne" data-id="' . $id . '">',
					'<a href="' . esc_url(get_post_permalink($id)) . '" target="_blank" class="waic-post-link">' . esc_html($post->post_title) . '</a>',
					$this->getTaxonomyTermsList($id, 'category'),
					$this->getTaxonomyTermsList($id, 'post_tag'),
					get_the_author_meta( 'display_name' , $authorId ),
					esc_html($post->post_date),
				);
			}
		}
		wp_reset_query();
		
		return array(
			'data' => $rows,
			'total' => $totalCount,
		);
	}
	public function getTaxonomyTermsList( $postId, $taxonomy ) {
		$list = '';
		$terms = get_the_terms( $postId, $taxonomy );
		if ( ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				$list .= $term->name . ', ';
			}
			$list = substr($list, 0, -2);
		}
		return $list;
	}
	public function addSearchByTitle( $where, $wp_query ) {
		global $wpdb;
		if (!empty($wp_query->get( 'waic_post_title' ))) {
			$where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'%' . esc_sql( $wpdb->esc_like( $wp_query->get( 'waic_post_title' ) ) ) . '%\'';
		}
		return $where;
	}
	
	
	public function convertTaskParameters( $params, $toDB = true ) {
		$params['common']['mode'] = 'bulk';
		if ($toDB && isset($params['posts'])) {
			$params['posts'] = json_decode(stripslashes($params['posts']));
		}
		if ($toDB && isset($params['links'])) {
			$params['links'] = json_decode(stripslashes($params['links']));
		}
		return $params;
	}
	public function controlTaskParameters( $params, &$error = '' ) {
		$common = WaicUtils::getArrayValue($params, 'common', array(), 2);
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		if (empty($common)) {
			$error = $e;
			return false;
		}
		
		$mode = WaicUtils::getArrayValue($common, 'type', '', 0, array('one', 'all'));
		if (empty($mode)) {
			$error = $e . ': ' . __('Mode', 'ai-copilot-content-generator');
			return false;
		}
		$posts = WaicUtils::getArrayValue($params, 'posts');
		if (empty($posts)) {
			$error = $e . ': ' . __('Target Articles.', 'ai-copilot-content-generator');
			return false;
		}
		$posts = json_decode(stripslashes($posts));
		
		if (empty($posts)) {
			$error = $e . ': ' . __('Target Articles', 'ai-copilot-content-generator');
			return false;
		}
		$isOne = true;
		if ('all' == $mode) {
			$links = WaicUtils::getArrayValue($params, 'links');
			if (empty($links)) {
				$error = $e . ': ' . __('Target links.', 'ai-copilot-content-generator');
				return false;
			}
			$links = json_decode(stripslashes($links));
			if (empty($links)) {
				$error = $e . ': ' . __('Target links', 'ai-copilot-content-generator');
				return false;
			}
			foreach ($links as $link) {
				if (empty($link[0])) {
					$error = __('Field Link to Insert in Target links Table must be filled in.', 'ai-copilot-content-generator');
					return false;
				} 
				if (empty($link[1])) {
					$error = __('Field Keyword (Anchor) in Target links Table must be filled in.', 'ai-copilot-content-generator');
					return false;
				}
				if (empty($link[2])) {
					$error = __('Field Paragraph Placement in Target links Table must be filled in.', 'ai-copilot-content-generator');
					return false;
				}
			}
			$isOne = false;
		}
		foreach ($posts as $post) {
			if (empty($post[1])) {
				if ($isOne) {
					$error = __('Field Link to Insert in Target articles Table must be filled in.', 'ai-copilot-content-generator');
					return false;
				}
			} elseif (empty($post[2])) {
				$error = __('Field Keyword (Anchor) in Target articles Table must be filled in.', 'ai-copilot-content-generator');
				return false;
			}
			if (empty($post[3])) {
				$error = __('Field Paragraph Placement in Target articles Table must be filled in.', 'ai-copilot-content-generator');
				return false;
			}
		}


		return empty($error);
	}
	
	public function getBulkResultsList( $params, $param = false ) {
		$taskId = WaicUtils::getArrayValue($params, 'task_id', 0, 1);
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$orderBy = 'id';
		$sortOrder = 'ASC';
		$model = WaicFrame::_()->getModule('postscreate')->getModel();
		$model->setWhere(array('task_id' => $taskId));

		// Get total pages count for current request
		$totalCount = $model->getCount(array('clear' => array('selectFields')));
		if ($length > 0) {
			if ($start >= $totalCount) {
				$start = 0;
			}
			$this->setLimit($start . ', ' . $length);
		}

		$model->setOrderBy($orderBy)->setSortOrder($sortOrder);
		$data = $model->getFromTbl();
		
		if (empty($data)) {
			$data = array();
		} else {
			$frame = WaicFrame::_();
			$data = $this->prepareBulkResultsForTbl($data);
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
		$model = WaicFrame::_()->getModule('postscreate')->getModel();
		
		$statuses = $model->getStatuses();
		foreach ($posts as $post) {
			$id = $post['id'];
			$status = $post['status'];
			$newId = $post['post_id'];
			$params = WaicUtils::jsonDecode($post['params']);
			$results = WaicUtils::jsonDecode($post['results']);
			//$title = WaicUtils::getArrayValue($results, 'title');
			$postId = WaicUtils::getArrayValue($params, 'post_id');
			$postObj = get_post($postId);
			if (!$postObj) {
				continue;
			}
			$rows[] = array(
				'<input type="checkbox" class="waicCheckOne" data-post="' . esc_attr($id) . '">',
				'<a href="' . esc_url(get_post_permalink($postId)) . '" target="_blank" class="waic-post-link">' . esc_html($postObj->post_title) . '</a>',
				'<a href="#" class="waic-result-preview" data-post="' . esc_attr($id) . '" data-post-status="' . esc_attr($status) . '" data-can-publish="' . ( $model->canPostPublish($status) ? 1 : 0 ) . '">' . $preview . '</a>',
				empty($statuses[$status]) ? '' : $statuses[$status],
				empty($newId) ? '' : '<a href="' . esc_url(get_post_permalink($newId)) . '" target="_blank" class="waic-post-link">' . esc_html($view) . '</a>',
			);
		}
		return $rows;
	}

	public function clearEtaps( $taskId, $ids = false, $withContent = true ) {
		$taskId = (int) $taskId;
		$model = WaicFrame::_()->getModule('postscreate')->getModel();
		/*if ($withContent) {
			//$model->unpublishEtaps($taskId, $ids);
			//$model->deleteImages($taskId, $ids);
		}*/
		if (empty($ids)) {
			$model->delete(array('task_id' => $taskId));
		} else {
			$model->removeGroup($ids);
		}
		return true;
	}
	public function cancelTaskEtaps( $taskId, $ids ) {
		$taskId = (int) $taskId;
		if (empty($taskId) || !is_array($ids)) {
			return true;
		}
		$workspace = WaicFrame::_()->getModule('workspace');
		$tasksModel = $workspace->getModel('tasks');
		$task = $tasksModel->getById($taskId);
		if (!empty($task)) {
			$model = WaicFrame::_()->getModule('postscreate')->getModel();
			foreach ($ids as $id) {
				$model->updateById(array('post_id' => 0, 'status' => 9, 'pub_mode' => 0), $id);
			}
			$task = $workspace->getModel()->controlSteps($task, $model);
		}
		
		return true;
	}
	public function addPromptVarOptions( $options ) {
		$options['link_to_insert#'] = 3;
		$options['paragraph#'] = 2;
		$options['anchor#'] = 3;
		return $options;
	}
	
	public function prepareGeneration( $task ) {
		$params = WaicUtils::getArrayValue($task, 'params', array(), 2);
		if (empty($params)) {
			WaicFrame::_()->pushError(esc_html__('Tasks parameters empty', 'ai-copilot-content-generator'));
			return false;
		}
		$taskId = $task['id'];
		$common = WaicUtils::getArrayValue($params, 'common', array(), 2);
		
		$topics = array();
		$vars = array(
			'prompt_paragraph' => 'links_paragraph', 
			'prompt_place' => 'links_place',
			'pub_mode' => ( 'now' == WaicUtils::getArrayValue($common, 'publish') ? 1 : 0 ),
		);
		
		$modeOne = 'one' == WaicUtils::getArrayValue($common, 'type');

		$params['without_topic'] = 1;

		$i = 0;
		$places = array();
		if (!$modeOne) {
			$links = WaicUtils::getArrayValue($params, 'links', array(), 2);
			if (empty($links)) {
				WaicFrame::_()->pushError(esc_html__('Target links parameters empty', 'ai-copilot-content-generator'));
				return false;
			}
			foreach ($links as $link) {
				if (is_array($link) && count($link) == 3) {
					if (!empty($link[0]) && !empty($link[1])) {
						$i++;
						$vars['link_to_insert' . $i] = $link[0];
						$vars['anchor' . $i] = $link[1];
						$places[$i] = WaicUtils::getArrayValue($link, 2, 'auto');
					}
				}
			}
		}
		
		
		$posts = WaicUtils::getArrayValue($params, 'posts', array(), 2);
		foreach ($posts as $p) {
			if (!is_array($p) || count($p) < 4) {
				continue;
			}
			$postId = isset($p[0]) ? trim($p[0]) : '';
			if (empty($postId)) {
				continue;
			}
			$postObj = get_post($postId);
			if ($postObj) {
				$body = $postObj->post_content;
				$title = $postObj->post_title;
			} else {
				continue;
			}
			
			$link = isset($p[1]) ? trim($p[1]) : '';
			$anchor = isset($p[2]) ? trim($p[2]) : '';
			
			if ($modeOne && ( empty($link) || empty($anchor) )) {
				continue;
			}
			
			$postVars = array(
				'post_id' => $postId,
				'original_article_body' => $body,
				'original_article_title' => $title,
			);
			$placesAll = $places;
			$j = $i;
			if (!empty($link) && !empty($anchor)) {
				$j = $i + 1;
				$postVars['link_to_insert' . $j] = $link;
				$postVars['anchor' . $j] = $anchor;
				$placesAll[$j] = WaicUtils::getArrayValue($p, 3, 'auto');
			}
			$postVars['cnt_paragraphs'] = $j;
			$postVars['places'] = $placesAll;
			
			$topics[] = array('', '', array_merge($postVars, $vars));
		}
		//$params['common']['mode'] = 'bulk';
		$params['fields'] = array('paragraph' => array(1), 'place' => array(1));
		$params['bulk'] = array('topics' => $topics);
		
		return WaicFrame::_()->getModule('postscreate')->getModel()->prepareGeneration($task, false, $params);
	}
	public function doGeneration( $task, $aiProvider ) {
		$taskId = $task['id'];
		WaicFrame::_()->saveDebugLogging('Start generation for PostFields task ID=' . $taskId);
		
		$model = WaicFrame::_()->getModule('postscreate')->getModel();
		$task = WaicFrame::_()->getModule('workspace')->getModel()->controlSteps($task, $model);
		
		$result = false;
		
		$model->setAiProvider($aiProvider);
		$model->resetEtaps($taskId);
		do {
			$etap = $model->getEtapForGeneration($taskId);
			if ($etap) {
				$taskSteps = $model->getGeneratedSteps($taskId);
				$result = $model->doGenerationEtap($etap, $taskSteps);

				if (false === $result) {
					$result = 7;
					break;
				}
				if (8 === $result || 7 === $result) {
					break;
				}
			} else {
				$result = ( 18 === $result ? 8 : 3 );
				break;
			}
		} while (true);
		
		if ($this->isAllPublished($taskId)) {
			$result = 4;
		}
		$params = array('status' => $result);
		WaicFrame::_()->saveDebugLogging('Stop generation for PostFields task ID=' . $taskId . '. Set status=' . $result);
		return $params;
	}


	public function getAllCountSteps( $taskId ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->getAllCountSteps($taskId);
	}
	public function editResults( $taskId, $edited, $refresh ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->editResults($taskId, $edited, $refresh);
	}
	public function getGeneratedSteps( $taskId ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->getGeneratedSteps($taskId);
	}
	public function isAllPublished( $taskId ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->isAllPublished($taskId);
	}
	public function publishResults( $taskId, $publish ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->publishResults($taskId, $publish);
	}
	public function addPublishResults( $found, $data ) {
		$body = $this->insertParagraphs($data['post_data'], false);
		if (!empty($body)) {
			$postId = $data['post_id'];
			$post = get_post( $postId, ARRAY_A );
			if ($post) {
				$post['post_content'] = $body;
				$postId = wp_update_post($post);
				if ( is_wp_error($postId) ) {
					WaicFrame::_()->pushError($postId->get_error_message());
					return false;
				}
			} else {
				WaicFrame::_()->pushError('Invalid post ' . $postId);
				return false;
			}
		}

		return 0;
	}
	public function addPostsLinksOptions( $options ) {
		$options['prompts']['links_paragraph'] = 'Generate a contextually relevant section for the article. The section must integrate the keyword {anchor#} as anchor text for the link {link_to_insert#}. ' . PHP_EOL . PHP_EOL .
			'Article details: ' . PHP_EOL .
			'Title: {original_article_title} ' . PHP_EOL .
			'Article body: {original_article_body} ' . PHP_EOL . PHP_EOL .
			' Instructions: ' . PHP_EOL .
			'- Additional input for the section: {additional_prompt} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Start the section with an <h3> heading. ' . PHP_EOL .
			'- Write a short section (300–500 characters) that aligns with the article\'s theme. ' . PHP_EOL .
			'- Use HTML tags for headings, paragraphs (<p>), and links (<a>). ' . PHP_EOL .
			'- The keyword {anchor#} must be integrated naturally in this format: <a href="{link_to_insert#}">{anchor#}</a>. ' . PHP_EOL .
			'- Do not include any document-level tags like <html>, <head>, or <body>. ' . PHP_EOL .
			'- Ensure the section is optimized for SEO, compelling, and well-organized. ' . PHP_EOL . PHP_EOL .
			'Return only the section body in clean HTML format without any additional text or symbols.';
		$options['prompts']['links_place'] = 'We want to integrate the new paragraph into the following article: ' . PHP_EOL .
			'Article title: {original_article_title} ' . PHP_EOL .
			'Article body: {original_article_body} ' . PHP_EOL .
			'The new paragraph we want to integrate: ' . PHP_EOL .
			'New paragraph: {paragraph#} ' . PHP_EOL . PHP_EOL .
			'Your task: ' . PHP_EOL .
			'Find the most contextually relevant sentence from the article body where the new paragraph fits best. Return only the exact sentence after which the new paragraph should be placed. ' . PHP_EOL .
			'Important instructions: ' . PHP_EOL .
			'- Respond with only the exact sentence, preserving every word, comma, and character exactly as it appears in the article body. ' . PHP_EOL .
			'- Do not include any other words, symbols, explanations, or formatting. ' . PHP_EOL .
			'- Focus on logical relevance between the new paragraph and the chosen sentence\'s context. ' . PHP_EOL .
			'- If the paragraph is better suited at the very beginning or the very end of the article, return the word “Introduction” for the beginning or “Conclusion” for the end. ';
		return $options;
	}
	public function insertParagraphs( $data, $preview = true ) {
		$body = '';
		$params = WaicUtils::getArrayValue($data, 'params', array(), 2);
		if (empty($params)) {
			return false;
		}
		$body = htmlspecialchars_decode(WaicUtils::getArrayValue($params, 'original_article_body'), ENT_QUOTES);
		if (empty($body)) {
			return false;
		}
		if (3 != $data['status'] && 4 != $data['status']) {
			return false;
		}
		$results = WaicUtils::getArrayValue($data, 'results', array(), 2);
		$paragraphs = WaicUtils::getArrayValue($results, 'paragraph', array(), 2);
		if (empty($paragraphs)) {
			return $body;
		}
		$paragraphs = WaicUtils::getArrayValue($paragraphs, 'r', array(), 2);
		$places = WaicUtils::getArrayValue($params, 'places', array(), 2);
		$place = WaicUtils::getArrayValue($results, 'place', array(), 2);
		$afters = WaicUtils::getArrayValue($place, 'r', array(), 2);
		foreach ($paragraphs as $i => $txt) {
			$txt = empty($txt['s']) ? '' : htmlspecialchars_decode(WaicUtils::getArrayValue($txt, 'r'), ENT_QUOTES);
			if ($preview) {
				$txt = '<div class="waic-paragraf-preview">' . $txt . '</div>';
			}
			
			$mode = empty($afters[$i]['r']) ? ( empty($places[$i]) ? 'end' : $places[$i] ) : 'auto';
			if ('auto' == $mode) {
				$after = htmlspecialchars_decode($afters[$i]['r'], ENT_QUOTES);
				if ('Introduction' == $after) {
					$mode = 'begin';
				} else if ('Conclusion' == $after) {
					$mode = 'end';
				}
			}
			switch ($mode) {
				case 'auto':
					//$after = $afters[$i]['r'];
					$pos = WaicUtils::mbstrpos($body, $after);
					if (false !== $pos) {
						$b = WaicUtils::mbsubstr($body, 0, $pos) . $after;
						$e = WaicUtils::mbsubstr($body, $pos + WaicUtils::mbstrlen($after));
						if (WaicUtils::mbsubstr(trim($e), 0, 1) == '<') {
							$tag = WaicUtils::mbstrpos($e, '>');
							if (false !== $tag) {
								$b .= WaicUtils::mbsubstr($e, 0, $tag + 1);
								$e = WaicUtils::mbsubstr($e, $tag + 1);
							}
						}
						$body = $b . $txt . $e;
					} else {
						$body .= $txt;
					}
					break;
				case 'begin':
					$body = $txt . $body;
					break;
				case 'end':
					$body .= $txt;
					break;
			}
		}
		
		return $body;
	}
}
