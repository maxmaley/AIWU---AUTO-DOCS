<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicPostsRssModel extends WaicModel {
	// status = 8 - nothing doing
	// status = 5 - wait cycle time (first or after all post/media generation)
	// status = 1 - rss-feed parsed & waiting for post generation
	
	//private $_fields = null;
	private $_socials = null;
	private $_rssUrl = null;
	
	public function isDeleteByCancel() {
		return false;
	}
	public function canUnpublish() {
		return true;
	}
	
	public function addPostFields( $fields ) {
		$fields['title']['modes'] = array(
			'gen_by_topic' => __('Rephrase the original title', 'ai-copilot-content-generator'),
			'gen_by_body' => __('Generate based on article', 'ai-copilot-content-generator'),
		);
		$fields['title']['modes_tooltip'] = __('This setting determines how the article title will be generated.', 'ai-copilot-content-generator');
		$fields['body']['modes'] = array(
			'single' => __('Single-prompt article', 'ai-copilot-content-generator'),
		);
		unset($fields['body']['custom_sections']);
		$fields['body']['source_links'] = array(
			'yes' => __('Yes', 'ai-copilot-content-generator'),
			'no' => __('No', 'ai-copilot-content-generator'),
		);
		unset($fields['date']);
		$socials = $this->getSocials();
		foreach ($socials as $key => $d) {
			$fields[$key] = $d;
		}
		
		return $fields;
	}
	public function addPromptVarOptions( $options ) {
		//$options['original_article_title'] = 0;
		//$options['original_article_body'] = 0;
		return $options;
	}
	
	public function getSocials() {
		if (is_null($this->_socials)) {
			$this->_socials = array(
				'facebook' => array(
					'label' => __('Facebook', 'ai-copilot-content-generator'),
					'required' => false,
					'multi' => false,
					'modes' => array(
						'gen_by_article' => __('Generate based on article', 'ai-copilot-content-generator'),
					),
					'images' => array(
						'article' => __('Use the same one as in the article', 'ai-copilot-content-generator'),
						'no' => __('Without image', 'ai-copilot-content-generator'),
					),
					'hidden' => true,
					'base64' => true,
					'tab' => true,
				),
				'twitter' => array(
					'label' => __('X (Twitter)', 'ai-copilot-content-generator'),
					'required' => false,
					'multi' => false,
					'modes' => array(
						'gen_by_article' => __('Generate based on article', 'ai-copilot-content-generator'),
					),
					'images' => array(
						'article' => __('Use the same one as in the article', 'ai-copilot-content-generator'),
						'no' => __('Without image', 'ai-copilot-content-generator'),
					),
					'hidden' => true,
					'base64' => true,
					'tab' => true,
				),
				'instagram' => array(
					'label' => __('Instagram', 'ai-copilot-content-generator'),
					'required' => false,
					'multi' => false,
					'modes' => array(
						'gen_by_article' => __('Generate based on article', 'ai-copilot-content-generator'),
					),
					'images' => array(
						'article' => __('Use the same one as in the article', 'ai-copilot-content-generator'),
						'no' => __('Without image', 'ai-copilot-content-generator'),
					),
					'hidden' => true,
					'base64' => true,
					'tab' => true,
				),
				'linkedin' => array(
					'label' => __('Linkedin', 'ai-copilot-content-generator'),
					'required' => false,
					'multi' => false,
					'modes' => array(
						'gen_by_article' => __('Generate based on article', 'ai-copilot-content-generator'),
					),
					'images' => array(
						'article' => __('Use the same one as in the article', 'ai-copilot-content-generator'),
						'no' => __('Without image', 'ai-copilot-content-generator'),
					),
					'hidden' => true,
					'base64' => true,
					'tab' => true,
				),
			);
		}
		return $this->_socials;
	}
	public function canSheduled( $params ) {
		$rss = WaicUtils::getArrayValue($params, 'rss', array(), 2);
		return ( !empty($rss) && WaicUtils::getArrayValue($rss, 'mode', 'one') != 'one' && WaicUtils::getArrayValue($rss, 'frequency', 0, 1) > 1 );
	}
	
	public function addRssSocialOptions( $options ) {
		$options['prompts']['rss_title_topic'] = 'Rephrase the original article title to make it more engaging and SEO-friendly. Use the details provided below: ' . PHP_EOL .
			'- Original Article Title: {original_article_title} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the title: {additional_prompt_for_title} ' . PHP_EOL .
			'- Additional input for the article as a whole: {additional_prompt} ' . PHP_EOL .
			'- Title length: 50-60 characters ' . PHP_EOL . PHP_EOL .
			'Ensure the new title is captivating for readers, follows best SEO practices, and retains the essence of the original title. Return only the rephrased title without any additional symbols or text.';
		
		$options['prompts']['rss_title_body'] = 'Create a compelling and SEO-friendly article title based on the details provided below: ' . PHP_EOL .
			'- Article. {original_article_body} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the title: {additional_prompt_for_title} ' . PHP_EOL .
			'- Additional input for the article as a whole: {additional_prompt} ' . PHP_EOL .
			'- Title length: 50-60 characters ' . PHP_EOL . PHP_EOL .
			'Ensure the title adheres to the specified guidelines, follows best SEO practices, and is captivating for readers. Return only the title without any additional symbols or text.';
		$options['prompts']['rss_body'] = 'Generate a new engaging, informative, and well-structured article body based on the original article details below: ' . PHP_EOL .
			'- Title: {title} ' . PHP_EOL .
			'- Original Article Body: {original_article_body} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the article as a whole: {additional_prompt} ' . PHP_EOL .
			'- Additional input for the body: {additional_prompt_for_body} ' . PHP_EOL . PHP_EOL .
			'Use HTML tags for headings, paragraphs (<p>), lists, and other necessary formatting. Do not include any document-level tags like <html>, <head>, or <body>. ' . PHP_EOL . PHP_EOL .
			'Ensure the content is optimized for SEO, compelling, and well-organized. Return only the article body (without title) in clean HTML without any accompanying text.';
		$options['prompts']['linkedin'] = 'You are a professional social media marketer. Your task is to create a viral, engaging, and SEO-optimized LinkedIn post about our latest article on our website. The post should be structured, captivating, and optimized for LinkedIn`s recommendation systems. Include emojis and hashtags where appropriate. Avoid any formatting unsupported by LinkedIn, such as bold (**), italics (*), or Markdown. ' . PHP_EOL . PHP_EOL .
			'Follow this structure: ' . PHP_EOL .
			'- Attention-grabbing headline: Briefly summarize the key message of the article to hook readers. ' . PHP_EOL .
			'- Key takeaways: List the main points or highlights covered in the article. ' . PHP_EOL .
			'- Call-to-action with the Article URL: Encourage readers to click through to read the article. Do not embed hyperlinks within the text; simply place the Article URL. ' . PHP_EOL .
			'- Engagement prompt: Invite readers to share their thoughts or interact with the post. ' . PHP_EOL .
			'- Hashtags: Add relevant hashtags for discoverability. ' . PHP_EOL . PHP_EOL .
			'Use the details below to craft the post: ' . PHP_EOL .
			'- Article title: {title} ' . PHP_EOL .
			'- Article body: {body} ' . PHP_EOL .
			'- Article URL: {article_url} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the LinkedIn post: {additional_prompt_for_linkedin} ' . PHP_EOL . PHP_EOL .
			'Return only the LinkedIn post text in the specified structure.';
		$options['prompts']['twitter'] = 'You are a professional social media marketer. Your task is to create a viral, engaging, and SEO-optimized X(former Twitter) post about our latest article on our website. The post should be structured, captivating, and optimized for X(former Twitter)`s recommendation systems. Include emojis and hashtags where appropriate. Avoid any formatting unsupported by X(former Twitter), such as bold (**), italics (*), or Markdown. ' . PHP_EOL . PHP_EOL . 
			'Follow this structure: ' . PHP_EOL .
			'- Attention-grabbing headline: Briefly summarize the key message of the article to hook readers. ' . PHP_EOL .
			'- Key takeaways: List the main points or highlights covered in the article. ' . PHP_EOL .
			'- Call-to-action with the Article URL: Encourage readers to click through to read the article. Do not embed hyperlinks within the text; simply place the Article URL. ' . PHP_EOL .
			'- Engagement prompt: Invite readers to share their thoughts or interact with the post. ' . PHP_EOL .
			'- Hashtags: Add relevant hashtags for discoverability. ' . PHP_EOL . PHP_EOL .
			'Use the details below to craft the post: ' . PHP_EOL .
			'- Article title: {title} ' . PHP_EOL .
			'- Article body: {body} ' . PHP_EOL .
			'- Article URL: {article_url} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the X(former Twitter) post: {additional_prompt_for_twitter} ' . PHP_EOL . PHP_EOL .
			'VERY IMPORTANT: make sure the final post text is no longer than 260 characters. Check several times, no more than 260 characters! ' . PHP_EOL . PHP_EOL .
			'Return only the X(former Twitter) post text in the specified structure.';
		$options['prompts']['instagram'] = 'You are a professional social media marketer. Your task is to create a viral, engaging, and SEO-optimized Instagram post about our latest article on our website. The post should be captivating and optimized for Instagram`s recommendation systems. Include emojis and relevant hashtags. ' . PHP_EOL . PHP_EOL .
			'Avoid any formatting unsupported by Instagram, such as bold (**), italics (*), or Markdown. Do not include URLs, as they are not clickable on Instagram. ' . PHP_EOL . PHP_EOL .
			'Follow this structure: ' . PHP_EOL .
			'- Attention-grabbing headline: Briefly summarize the key message of the article to hook readers. ' . PHP_EOL .
			'- Key takeaways: List main points or highlights from the article. ' . PHP_EOL .
			'- Engagement prompt: Invite readers to share their thoughts or interact with the post. ' . PHP_EOL .
			'- Hashtags: Add relevant hashtags for discoverability. ' . PHP_EOL . PHP_EOL .
			'Use the details below to craft the post: ' . PHP_EOL .
			'- Article title: {title} ' . PHP_EOL .
			'- Article body: {body} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the Instagram post: {additional_prompt_for_instagram} ' . PHP_EOL . PHP_EOL .
			'Return only the Instagram post text in the specified structure.';
		$options['prompts']['facebook'] = 'You are a professional social media marketer. Your task is to create a viral, engaging, and SEO-optimized Facebook post about our latest article on our website. The post should be structured, captivating, and optimized for  Facebook`s recommendation systems. Include emojis and hashtags where appropriate. Avoid any formatting unsupported by Facebook, such as bold (**), italics (*), or Markdown. ' . PHP_EOL . PHP_EOL .
			'Follow this structure: ' . PHP_EOL .
			'- Attention-grabbing headline: Briefly summarize the key message of the article to hook readers. ' . PHP_EOL .
			'- Key takeaways: List the main points or highlights covered in the article. ' . PHP_EOL .
			'- Call-to-action with the Article URL: Encourage readers to click through to read the article. Do not embed hyperlinks within the text; simply place the Article URL. ' . PHP_EOL .
			'- Engagement prompt: Invite readers to share their thoughts or interact with the post. ' . PHP_EOL .
			'- Hashtags: Add relevant hashtags for discoverability. ' . PHP_EOL . PHP_EOL .
			'Use the details below to craft the post: ' . PHP_EOL .
			'- Article title: {title} ' . PHP_EOL .
			'- Article body: {body} ' . PHP_EOL .
			'- Article URL: {article_url} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Additional input for the Facebook post: {additional_prompt_for_facebook} ' . PHP_EOL . PHP_EOL .
			'Return only the Facebook post text in the specified structure.';
		return $options;
	}
	
	public function convertTaskParameters( $params, $toDB = true ) {
		$params['common']['mode'] = 'bulk';
		return $params;
	}
	public function controlTaskParameters( $params, &$error = '' ) {
		$rss = WaicUtils::getArrayValue($params, 'rss', array(), 2);
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		if (empty($rss)) {
			$error = $e;
			return false;
		}
		$url = WaicUtils::getArrayValue($rss, 'url');
		if (empty($url)) {
			$error = $e . ': ' . __('RSS feed URL', 'ai-copilot-content-generator');
			return false;
		}
		$mode = WaicUtils::getArrayValue($rss, 'mode', '', 0, array('new', 'all', 'one'));
		if (empty($mode)) {
			$error = $e . ': ' . __('Mode', 'ai-copilot-content-generator');
			return false;
		}
		if ('one' != $mode) {
			$frequency = WaicUtils::getArrayValue($rss, 'frequency', 0, 1);
			if (empty($frequency)) {
				$error = $e . ': ' . __('Frequency', 'ai-copilot-content-generator');
				return false;
			}
			$posts = WaicUtils::getArrayValue($rss, 'posts', '', 0, array('all', 'max', 'cnt'));
			if (empty($posts)) {
				$error = $e . ': ' . __('Posts Per Cycle', 'ai-copilot-content-generator');
				return false;
			}
			if ('all' != $posts) {
				$cnt = WaicUtils::getArrayValue($rss, 'cnt', 0, 1);
				if (empty($cnt)) {
					$error = $e . '.';
					return false;
				}
			}
		}
		if (isset($params['fields']) && isset($params['fields']['custom']) && is_array($params['fields']['custom'])) {
			foreach ($params['fields']['custom'] as $field => $data) {
				if (WaicUtils::getArrayValue($data, 'mode') == 'generate' && empty($data['prompt'])) {
					$error = $e . ': ' . __('Description for custom field', 'ai-copilot-content-generator') . ' ' . $field;
					return false;
				}
			}
		}
		return empty($error);
	}
	public function addTaskColumns( $columns, $params ) {
		$rss = WaicUtils::getArrayValue($params, 'rss', array(), 2);
		$cycle = 0;
		if (!empty($rss)) {
			if (WaicReq::getVar('typ', 'post') == 'save') {
				$columns['status'] = 8;
			} else {
				$mode = WaicUtils::getArrayValue($rss, 'mode', '');
				if ('one' != $mode) {
					$cycle = WaicUtils::getArrayValue($rss, 'frequency', 0, 1) * 60;
				}
			}
		}
		$columns['cycle'] = $cycle;
		return $columns;
	}
	public function activedSchedule( $taskId, $isOn ) {
		$taskId = (int) $taskId;
		if (empty($taskId)) {
			return true;
		}
		$model = WaicFrame::_()->getModule('workspace')->getModel('tasks');
		$task = $model->getTask($taskId);

		if (!empty($task)) {
			$cycle = 0;
			if ($isOn) {
				$params = WaicUtils::getArrayValue($task, 'params', array(), 2);
				if (empty($params)) {
					return true;
				}
				$rss = WaicUtils::getArrayValue($params, 'rss', array(), 2);
				$mode = WaicUtils::getArrayValue($rss, 'mode');
				if ('one' != $mode) {
					$cycle = WaicUtils::getArrayValue($rss, 'frequency', 0, 1) * 60;
				}
			}
			$status = $task['status'];
			if (empty($cycle)) {
				if (5 == $status) {
					$status = $this->isAllPublished($taskId) ? 4 : 3;
				}
			} else if ( 3 == $status || 4 == $status ) {
				$status = 5;
			}

			$model->updateById(array('cycle' => $cycle, 'status' => $status), $taskId);
			
		}
	}
	public function prepareBulkResultsForTbl( $posts, $withSocials = true ) {
		$rows = array();
		$preview = esc_html__('Preview', 'ai-copilot-content-generator');
		$publish = esc_html__('Publish', 'ai-copilot-content-generator');
		$cancel = esc_html__('Cancel', 'ai-copilot-content-generator');
		$delete = esc_html__('Delete', 'ai-copilot-content-generator');
		$view = esc_html__('View', 'ai-copilot-content-generator');
		$statusT = esc_html__('Status', 'ai-copilot-content-generator');
		$getT = esc_html__('Get Post', 'ai-copilot-content-generator');
		$waiting = '...';
		$socials = $this->getSocials();

		$statuses = WaicFrame::_()->getModule('postscreate')->getModel()->getStatuses();
		foreach ($posts as $post) {
			$id = $post['id'];
			$status = $post['status'];
			$st = $status;
			$params = WaicUtils::jsonDecode($post['params']);
			$order = WaicUtils::getArrayValue($params, 'order');

			$postId = $post['post_id'];
			$gen = ( 3 == $status || 4 == $status );
			$pub = ( 4 == $status );
			if (3 == $status && !empty($postId)) {
				$status = 4;
			}

			$row = array(
				'<input type="checkbox" class="waicCheckOne" data-post="' . esc_attr($id) . '">',
				$post['added'],
				'<a href="' . esc_url(WaicUtils::getArrayValue($params, 'source_link')) . '" class="waic-sourse-link" target="_blank">' . WaicUtils::getArrayValue($params, 'topic') . '</a>',
				'<div class="waic-post-status" data-post-status="' . esc_attr($status) . '">' . $statusT . ': ' . ( empty($statuses[$status]) ? '' : $statuses[$status] ) . '</div>' . 
				'<div class="waic-post-actions">' . 
					( 4 == $status ? '<a href="' . ( empty($postId) ? '#' : esc_url(get_post_permalink($postId)) ) . '" target="_blank" class="waic-post-link">' . $view . '</a>'  : '' ) .
					( 4 != $status ? '<a href="#" class="waic-result-preview" data-post="' . esc_attr($id) . '">' . $preview . '</a>' : '' ) .
					( 3 == $status ? '<a href="#" class="waic-post-publish waic-post-action" data-action="publish" data-param="main" data-post="' . esc_attr($id) . '">' . $publish . '</a>' : '' ) .
					( !$gen && 9 != $status ? '<a href="#" class="waic-post-cancel waic-post-action" data-action="cancel" data-mod="postsrss" data-post="' . esc_attr($id) . '">' . $cancel . '</a>' : '' ) .
				'</div>',
			);
			if ($withSocials) {
				$social = '';
				foreach ($socials as $s => $d) {
					if (in_array($s, $order)) {
						$social .= '<div class="waic-post-social">' . $d['label'] . ': ' . ( $pub ? '<a href="#" class="waic-get-social" data-social="' . $s . '" data-post="' . esc_attr($id) . '">' . $getT . '</a>' : '<span>' . $waiting . '</span>' ) . '</div>'; 
					}
				}
				$row[] = $social;
			}
			$rows[] = $row;
			
		}
		return $rows;
	}
	public function getSocialPost( $taskId, $postId, $social ) {
		$postData = WaicFrame::_()->getModule('postscreate')->getModel()->getTaskResults($taskId, $postId);
		if (empty($postData)) {
			WaicFrame::_()->pushError(esc_html__('Post not found', 'ai-copilot-content-generator'));
			return false;
		}
		if (empty($postData['post_id'])) {
			WaicFrame::_()->pushError(esc_html__('Article is not published', 'ai-copilot-content-generator'));
			return false;
		}
		$postUrl = get_post_permalink($postData['post_id']);
		$result = WaicUtils::getArrayValue($postData['results'], $social, array(), 2);
		if (empty($result) || ( WaicUtils::getArrayValue($result, 's', 0, 1) != 1 ) || empty(WaicUtils::getArrayValue($result, 'r'))) {
			WaicFrame::_()->pushError(esc_html__('Social post is not renerated', 'ai-copilot-content-generator'));
			return false;
		}
		$text = str_replace("\n", '<br>', WaicUtils::getArrayValue($result, 'r'));
		if ($postUrl) {
			//$text = str_replace('{article_url}', '<a href="' . esc_url($postUrl) . '">' . esc_html__('link', 'ai-copilot-content-generator') . '</a>', $text);
			$text = str_replace('{article_url}', $postUrl, $text);
		}
		return $text;
	}
	public function clearEtaps( $taskId, $ids = false, $withContent = true ) {
		$taskId = (int) $taskId;
		$model = WaicFrame::_()->getModule('postscreate')->getModel();
		if ($withContent) {
			$model->unpublishEtaps($taskId, $ids);
			$model->deleteImages($taskId, $ids);
		}
		if (empty($ids)) {
			$model->delete(array('task_id' => $taskId));
		} else {
			$model->removeGroup($ids);
		}
		return true;
	}
	public function unpublishEtaps( $taskId, $ids = false ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->unpublishEtaps($taskId, $ids);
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
	
	public function prepareGeneration( $task ) {
		return array('cnt' => 1, 'steps' => 1);
	}
	public function doGeneration( $task, $aiProvider ) {
		$taskId = $task['id'];
		WaicFrame::_()->saveDebugLogging('Start generation for PostRss task ID=' . $taskId);
		
		$steps = $this->preparePosts($task);
		if (false === $steps) {
			$params = array('status' => 7, 'message' => substr(WaicFrame::_()->getLastError(), 0, 240));
			return $params;
		}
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
		if (3 === $result) {
			if (!empty($task['cycle'])) {
				$result = 5;
			} else if ($model->isAllPublished($taskId)) {
				$result = 4;
			}
		}
		$params = array('status' => $result);
		WaicFrame::_()->saveDebugLogging('Stop generation for PostRss task ID=' . $taskId . '. Set status=' . $result);
		return $params;
	}
	public function preparePosts( $task ) {
		
		$params = WaicUtils::getArrayValue($task, 'params', array(), 2);
		if (empty($params)) {
			WaicFrame::_()->pushError(esc_html__('Tasks parameters empty', 'ai-copilot-content-generator'));
			return false;
		}
		$taskId = $task['id'];
		
		$rss = WaicUtils::getArrayValue($params, 'rss', array(), 2);

		if (empty($rss['mode'])) {
			WaicFrame::_()->pushError(esc_html__('Tasks parameters damaged.', 'ai-copilot-content-generator'));
			return false;
		}
		$url = WaicUtils::getArrayValue($rss, 'url', '');
		if (empty($url)) {
			WaicFrame::_()->pushError(esc_html__('Error RSS feed URL', 'ai-copilot-content-generator'));
			return false;
		}
		$fields = WaicUtils::getArrayValue($params, 'fields', array(), 2);
		
		$rssItems = $this->getRssFeeds($url);
		if (false === $rssItems) {
			return false;
		}
		$topics = array();
		$vars = array();
		if (!empty($fields['title']) && is_array($fields['title'])) {
			$vars['prompt_title'] = ( 'gen_by_topic' == WaicUtils::getArrayValue($fields['title'], 'mode') ? 'rss_title_topic' : 'rss_title_body' );
		}
		$vars['prompt_body'] = 'rss_body';
		$vars['pub_mode'] = ( 'now' == WaicUtils::getArrayValue($rss, 'publish') ? 1 : 0 );
		$withSource = ( !empty($fields['body']) && is_array($fields['body']) && WaicUtils::getArrayValue($fields['body'], 'source_link') == 'yes' );

		$mode = $rss['mode'];
		$posts = WaicUtils::getArrayValue($rss, 'posts', 'all');
		$cnt = ( 'one' == $mode || 'all' == $posts ? 0 : WaicUtils::getArrayValue($rss, 'cnt', 0, 1) );
		
		$start = ( 'new' == $posts ? $task['created'] : false );

		/*foreach ($rssItems as $item) {
			error_log('link='.$item->get_link(),0);
			error_log('title='.strip_tags($item->get_title()),0);
			error_log('body='.strip_tags($item->get_content()),0);
			error_log('date='.$item->get_date('Y-m-d H:i:s'),0);
			$enclosure=$item->get_enclosure();
			if($enclosure){
				$enclosure_mime=$enclosure->get_medium(); 
					$enclosure_url=$enclosure->get_link();
					error_log('$enclosure_mime='.$enclosure_mime,0);
					error_log('$enclosure_url='.$enclosure_url,0);

			}
		}*/
		
		$added = 0;
		$getOrig = WaicUtils::getArrayValue($rss, 'get_orig') == 1;
		//$getOrig = true;
		foreach ($rssItems as $item) {
			$link = $item->get_link();
			if ($link) {
				if ($start && $item->get_date('Y-m-d H:i:s') < $start) {
					continue;
				}
				$uniq = md5($link);
				if (WaicDb::get('SELECT 1 FROM `@__posts_create` WHERE task_id=' . $taskId . " AND uniq='" . $uniq . "'", 'one') == 1) {
					continue;
				}
				$body = '';
				$content = $item->get_content();
				if ($getOrig) {
					$body = $this->getOriginalBody($link);
					WaicFrame::_()->saveDebugLogging(array('Original Article Body:' => $body));
					//return false;
					
					if (empty($body) || strlen($body) < strlen($content)) {
						$body = '';
					}
				}
				if (empty($body)) {
					$body = strip_tags($content);
					WaicFrame::_()->saveDebugLogging(array('Use Rss Decription as Body:' => $body));
				}
				$itemVars = array(
					'source_link' => $link,
					'original_article_body' => $body,
					'original_article_title' => strip_tags($item->get_title()),
					'uniq' => $uniq,
				);
				$enclosure = $item->get_enclosure();
				if ($enclosure) {
					$itemVars['source_img'] = $enclosure->get_link();
				}
				$title = $item->get_title();
				if ($withSource) {
					$itemVars['addtext_body'] = '<br><br><p>Source: <a href="' . $link . '" target="_blank">' . $title . '</a></p>';
				}
				$topics[] = array($title, '', array_merge($itemVars, $vars));
				$added++;
				if ($cnt > 0 && $added >= $cnt) {
					break;
				}
			}
		}
		
		$socials = WaicUtils::getArrayValue($params, 'socials', array(), 2);
		foreach ($socials as $key => $data) {
			$params['fields'][$key] = $data;
		}
		//$params['common']['mode'] = 'bulk';
		$params['bulk'] = array('topics' => $topics);
		
		return WaicFrame::_()->getModule('postscreate')->getModel()->prepareGeneration($task, false, $params);
	}
	
	public function getRssFeeds( $url, $maxitems = 0 ) {
		if (!function_exists('fetch_feed')) {
			require_once ABSPATH . 'wp-includes/feed.php';
		}
		$this->_rssUrl = $url;
		//add_filter('wp_feed_cache_transient_lifetime', 'feedCacheDisable', 10, 2);
		add_action('wp_feed_options', function ( &$feed ) {
			$feed->enable_cache(false);
		});
		
		$rss = fetch_feed($url);

		if (is_wp_error($rss)) {
			WaicFrame::_()->pushError($rss->get_error_message());
			return false;
		}

		$rssItems = $rss->get_items(0, $maxitems);

		return $rssItems;
	}
	public function getOriginalBody( $link ) {
		$body = '';
		$dom = new DOMDocument('1.0', 'UTF-8');

		$request = wp_remote_get( $link );
		if (is_wp_error($request)) {
			return $body;
		} else {
			$html = $request['body'];
		}
		if (empty($html)) {
			return $body;
		}
		$html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
		@$dom->loadHTML($html);
		$tags = array('article' => 1, 'body' => 1);
		$minLen = 100;
		foreach ($tags as $tag => $typ) {
			$block = ( empty($typ) ? $dom->getElementsById($tag) : $dom->getElementsByTagName($tag) );
			if ($block->length) {
				$dom->encoding = 'UTF-8';
				$body = $dom->saveHTML($block->item(0));
				$body = str_replace(array("\r", "\n", "\b", "\f", "\t"), array(' ', ' ', ' ', ' ', ' '), wp_strip_all_tags($body));
				if (strlen($body) > 100) {
					break;
				}
			}
		}
		return $body;
	}

	public function getAllCountSteps( $taskId ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->getAllCountSteps($taskId);
		//$all = WaicDb::get('SELECT sum(step) as step, sum(steps) as steps, count(*) as cnt FROM `@__posts_create` WHERE task_id=' . $taskId, 'row');
		//return $all ? $all : array('step' => 0, 'steps' => 0, 'cnt' => 0);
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
	
	/*public function publishPosts( $id, $publish, $param ) {
		$tasksModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
		$task = $tasksModel->getTask($id);
		
		$status = $task['status'];
		
		if ($tasksModel->canTaskUpdate($status)) {
			$postModel = WaicFrame::_()->getModule('postscreate')->getModel();
			
			if (empty($param) || 'main' == $param) {
				$return = $postModel->publishResults($id, $publish, 'postsrss', 'main' == $param );
			} else {
				$return = $this->publishSocials($id, $publish, 'postsrss', 'main' == $param );
			}
			if ($return) {
				if ($postModel->isAllPublished($id)) {
					if (!$tasksModel->updateTask($id, array('status' => 4))) {
						return false;
					}
				}
			}
		} else {
			WaicFrame::_()->pushError(esc_html(__('It is impossible to update task, since the task is in the status', 'ai-copilot-content-generator') . ' ' . $tasksModel->getStatuses($status)));
			return false;
		}
		return true;
	}*/
	public function publishResults( $taskId, $publish ) {
		return WaicFrame::_()->getModule('postscreate')->getModel()->publishResults($taskId, $publish);
	}
	public function publishSocials( $taskId, $postId, $social ) {
	}
}
