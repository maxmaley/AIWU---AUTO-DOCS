<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicProductsfieldsModel extends WaicModel {
	protected $taxonomies = array();

	public function isDeleteByCancel() {
		return true;
	}
	public function canUnpublish() {
		return false;
	}
	
	public function addProductstFields( $fields ) {
		$genText = __('Generate based on current product details and user input', 'ai-copilot-content-generator');
		
		
		$fields['title']['label'] = __('Name', 'ai-copilot-content-generator');
		$fields['title']['required'] = false;
		$fields['title']['modes'] = array('gen_by_topic' => $genText);
		
		$fields['excerpt']['label'] = __('Short Description', 'ai-copilot-content-generator');
		
		$fields['categories']['append'] = 1;
		$fields['categories']['taxonomy'] = 'product_cat';
		$fields['categories']['modes']['generate'] = $genText;
		$fields['categories']['modes_tooltip'] = __('This setting determines how the product categories will be generated', 'ai-copilot-content-generator');
		
		
		$fields['tags']['append'] = 1;
		$fields['tags']['taxonomy'] = 'product_tag';
		$fields['tags']['modes']['generate'] = $genText;
		$fields['tags']['modes_tooltip'] = __('This setting determines how the product tags will be generated', 'ai-copilot-content-generator');
		
		$fields['image']['label'] = __('Featured Image', 'ai-copilot-content-generator');
		$fields['image']['append'] = 1;
		$fields['image']['modes']['generate'] = $genText;
		$fields['image']['modes_tooltip'] = __('Choose how images for the product will be generated', 'ai-copilot-content-generator');
		$fields['image']['preset_tooltip'] = __('Select a predefined style or setting for the images to be generated, ensuring consistency with your product\'s content.', 'ai-copilot-content-generator');
		$fields['image']['orientation_tooltip'] = __('Choose the orientation for the images: square, horizontal, or vertical. Note: The DALL-E-2 model does not support product orientation options.', 'ai-copilot-content-generator');
		$fields['image']['alt_tooltip'] = __('Enable to automatically generate Alt text for images based on the product\'s topic.', 'ai-copilot-content-generator');

		unset($fields['body'], $fields['author'], $fields['date'], $fields['custom']);
		
		$fields['reviews'] = array(
			'label' => __('Product Reviews', 'ai-copilot-content-generator'),
			'required' => false,
			'multi' => false,
			'counts' => array(
				'fixed' => __('Fixed', 'ai-copilot-content-generator'),
				'random' => __('Random', 'ai-copilot-content-generator'),
			),
			'rates' => array(
				'fixed' => __('Fixed', 'ai-copilot-content-generator'),
				'random' => __('Random', 'ai-copilot-content-generator'),
			),
			'dates' => array(
				'fixed' => __('Fixed', 'ai-copilot-content-generator'),
				'random' => __('Random', 'ai-copilot-content-generator'),
			),
		);
		
		$custom = WaicFrame::_()->getModule('workspace')->getCustomTaxonomiesList('product');
		if (!empty($custom)) {
			$fields['custom'] = array(
				'label' => __('Custom taxonomies', 'ai-copilot-content-generator'),
				'required' => false,
				'multi' => true,
				'prompt_tooltip' => __('Provide a description in your own words of what this field does or is used for. This will help generate the correct value for the selected custom field of the product.', 'ai-copilot-content-generator'),
				'modes_tooltip' => __('This setting determines how the product custom field will be generated', 'ai-copilot-content-generator'),
				'modes' => array(
					'fixed' => __('Fixed value', 'ai-copilot-content-generator'),
					'generate' => $genText,
				),
				'taxonomies' => $custom,
			);
		}
		
		
		$fields = WaicUtils::insertKeyValuePair($fields, 'description', array(
			'label' => __('Description', 'ai-copilot-content-generator'),
			'required' => false,
			'multi' => false,
		), 'title');
		$fields = WaicUtils::insertKeyValuePair($fields, 'descriptionvars', array(
			'label' => __('Descriptions for variations', 'ai-copilot-content-generator'),
			'required' => false,
			'multi' => false,
			'hidden' => true,
		), 'description');
		return $fields;
	}
	public function searchProductsList( $params ) {
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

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
			'post_type' => 'product',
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
				'taxonomy' => 'product_cat',
				'field' => 'term_id',
				'terms' => $categories,
				'operator' => 'IN',
				'include_children' => false,
			);
		}
		$tags = WaicUtils::getArrayValue($params, 'filter_tags', array(), 2);
		if (!empty($tags)) {
			$args['tax_query'][] = array(
				'taxonomy' => 'product_tag',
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
					$this->getTaxonomyTermsList($id, 'product_cat'),
					$this->getTaxonomyTermsList($id, 'product_tag'),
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
		if (isset($params['fields'])) {
			$dtFields = array('reviews' => array('date', 'date_from', 'date_to'));
			foreach ($dtFields as $field => $data) {
				if (isset($params['fields'][$field])) {
					foreach ($data as $d) {
						if (!empty($params['fields'][$field][$d])) {
							$params['fields'][$field][$d] = $toDB ? WaicUtils::convertDateTimeToDB($params['fields'][$field][$d]) : WaicUtils::convertDateTimeToFront($params['fields'][$field][$d]);
						}
					}
				}
			}
		}
		return $params;
	}
	public function controlTaskParameters( $params, &$error = '' ) {
		if (!WaicUtils::isWooCommercePluginActivated()) {
			$error = __('You need to install and activate WooCommerce plugin', 'ai-copilot-content-generator');
			return false;
		}
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		if (empty($params['posts'])) {
			$error = $e . ': ' . __('Select products', 'ai-copilot-content-generator');
			return false;
		}
		
		if (empty($params['fields'])) {
			$error = $e . ': ' . __('Select product fields', 'ai-copilot-content-generator');
			return false;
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
	public function addProductsFieldsOptions( $options ) {
		$options['prompts']['product_title'] = 'Create a compelling and SEO-friendly WooCommerce product title based on the details provided below: ' . PHP_EOL . PHP_EOL .
			'- Old product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Additional input for the title: {additional_prompt_for_title} ' . PHP_EOL .
			'- Title length: {length_for_title} characters ' . PHP_EOL . PHP_EOL .
			'Ensure the product title adheres to the specified guidelines, incorporates the provided context and keywords, is optimized for SEO, and captivates potential customers. Return only the title without any additional symbols or text!';
		$options['prompts']['product_description'] = 'Create a detailed, compelling, and SEO-friendly WooCommerce product description based on the details provided below: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Old product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Additional input for the description: {additional_prompt_for_description} ' . PHP_EOL .
			'- Description length: {length_for_description} characters ' . PHP_EOL . PHP_EOL .
			'Ensure the product description is engaging, highlights the product\'s key features and benefits, incorporates relevant keywords for SEO, and provides all necessary details to help customers make an informed purchase. Return only the description without any additional symbols or text!';
		$options['prompts']['variation_description'] = 'Create a detailed, compelling, and SEO-friendly description for a product variation based on the details provided below: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Old product description: {product_description} ' . PHP_EOL .
			'- Old variation description: {variation_description#} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Product attributes: {product_attributes} ' . PHP_EOL .
			'- Variation attributes: {variation_attributes#} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Additional input for the description: {additional_prompt_for_descriptionvars} ' . PHP_EOL .
			'- Description length: {length_for_descriptionvars} characters ' . PHP_EOL . PHP_EOL .
			'Ensure the product description is engaging, highlights the product\'s key features and benefits, incorporates relevant keywords for SEO, and provides all necessary details to help customers make an informed purchase. Return only the description without any additional symbols or text!';
		$options['prompts']['product_excerpt'] = 'Create a concise, compelling, and SEO-friendly WooCommerce short description based on the details provided below: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Old product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Additional input for the short description: {additional_prompt_for_excerpt} ' . PHP_EOL .
			'- Short description length: {length_for_excerpt} characters ' . PHP_EOL . PHP_EOL .
			'Ensure the short description is concise, highlights the most important features and benefits of the product, and incorporates relevant keywords for SEO. Return only the short description without any additional symbols or text!';
		$options['prompts']['product_categories'] = 'Generate {number_of_categories} woocommerce product categories based on the provided content:  ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Old category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Number of categories: {number_of_categories} ' . PHP_EOL .
			'- Additional input for the categories: {additional_prompt_for_categories} ' . PHP_EOL . PHP_EOL .
			'Ensure the generated categories are relevant to the product, align with the provided context and keywords, and follow SEO best practices. Return only {number_of_categories} categories, separated by commas, without any additional symbols or text!';
		$options['prompts']['product_tags'] = 'Generate {number_of_tags} woocommerce product tags based on the provided content: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Old tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Number of tags: {number_of_tags} ' . PHP_EOL .
			'- Additional input for the tags: {additional_prompt_for_tags} ' . PHP_EOL . PHP_EOL .
			'Ensure the generated tags are relevant to the product, align with the provided context and keywords, and follow SEO best practices. Return only {number_of_tags} tags, separated by commas, without any additional symbols or text!';
		$options['prompts']['product_image'] = 'Create a high-quality and visually appealing product image that represents the product effectively, based on the provided details: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Image Preset: {image_preset}. {image_preset_description} ' . PHP_EOL .
			'- Additional input for the Image: {additional_prompt_for_image} ' . PHP_EOL . PHP_EOL .
			'Ensure the image effectively represents the product, visually communicates its purpose, and aligns with the provided details. The image should not include any text and should be suitable for use as a product image. Return only the image without any additional elements!';
		$options['prompts']['product_image_alt'] = 'We created an image for an article about the topic "{product_name}". Please generate an Alt text for this image. The Alt text must be between 10-70 characters long. Your response should contain only the Alt text, with no additional text or explanations.';
		$options['prompts']['product_custom'] = 'Generate content for a custom field of the WooCommerce product, adhering to the specific requirements and context provided: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Keywords (optional): {keywords} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL . PHP_EOL .
			'Generation Requirement: ' . PHP_EOL .
			'- Custom Field Type: {field_type_for_custom} ' . PHP_EOL .
			'- Desired Length: {length_for_custom} ' . PHP_EOL .
			'- Custom Field Description by User: {additional_prompt_for_custom} ' . PHP_EOL . PHP_EOL .
			'The response should directly address the custom field\'s purpose, strictly adhere to the specified Custom Field Type, match the Desired Length, and align with the Custom Field Description provided by the user. Present the response without any additional symbols or accompanying text.';
		$options['prompts']['product_reviews'] = 'Write a concise and authentic product review text for the following product based on the details provided below. The tone of the review should align with the implied star rating (e.g., positive, neutral, or critical), but avoid directly mentioning the number of stars: ' . PHP_EOL . PHP_EOL .
			'- Product name: {product_name} ' . PHP_EOL .
			'- Old product description: {product_description} ' . PHP_EOL .
			'- Product short description: {product_excerpt} ' . PHP_EOL .
			'- Category: {product_categories} ' . PHP_EOL .
			'- Tags: {product_tags} ' . PHP_EOL .
			'- Attributes: {product_attributes} ' . PHP_EOL .
			'- Custom fields: {custom_fields} ' . PHP_EOL .
			'- Additional context: {topic} ' . PHP_EOL .
			'- Keywords to include: {keywords} ' . PHP_EOL .
			'- Tone of voice: {tone_of_voice} ' . PHP_EOL .
			'- Language: {language} ' . PHP_EOL .
			'- Star rating: {star_rating#}/5 ' . PHP_EOL .
			'- Additional input for the Review Content: {additional_prompt_for_review} ' . PHP_EOL . PHP_EOL .
			'Include personal experience of use and focus on key features or issues based on the star rating: {star_rating#}/5, but avoid directly mentioning the number of stars. Keep the response limited to a single review sentence or two. Return only the review text without any additional symbols!';
		
		return $options;
	}
	/*public function addTaskColumns( $columns, $params ) {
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
	*/
	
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
		$options['product_name'] = 0;
		$options['product_description'] = 0;
		$options['product_excerpt'] = 0;
		$options['product_categories'] = 0;
		$options['product_tags'] = 0;
		$options['product_attributes'] = 0;
		$options['variation_attributes#'] = 3;
		$options['variation_description#'] = 3;
		$options['custom_fields'] = 0;
		$options['star_rating#'] = 3;
		return $options;
	}
	public function getAttributesList( $custom = false ) {
		$exclude = array('product_cat', 'product_tag', 'product_type', 'product_visibility', 'product_shipping_class');
		$taxs = array();
		foreach (get_object_taxonomies('product', 'objects') as $slug => $tax) {
			if (!in_array($slug, $exclude)) {
				$isCustom = strpos($slug, 'pa_') !== 0;
				if (( $isCustom && $custom ) || ( !$isCustom && !$custom )) {
					$taxs[$slug] = $tax->label;
				}
			}
		}
		return $taxs;
	}
	public function getCustomValuesList( $productId, $customs ) {
		$customStr = '';
		foreach ($customs as $slug => $name) {
			$terms = wc_get_product_terms($productId, $slug);
			if (!empty($terms)) {
				$taxTerms = array();
				foreach ($terms as $term) {
					$taxTerms[] = $term->name;
				}
				if (!empty($taxTerms)) {
					$customStr .= $name . ' (' . implode(', ', $taxTerms) . '); ';
				}
			}
			
		}
		return $customStr;
	}
	public function getAttributesValuesList( $product ) {
		$productId = $product->get_id();
		$attributes = $product->get_attributes();
		$attrStr = '';
		$separator = ', ';
		if ('product' == $product->post_type) {
			foreach ($attributes as $attribute) {
				$name = $attribute->get_name();
				$taxLabel = $name;
				$taxTerms = array();
				if ($attribute->is_taxonomy()) {
					$terms = get_the_terms($productId, $name);
					if (!empty($terms[0]) && $terms[0]->taxonomy) {
						$tax = $terms[0]->taxonomy;
						$tax_object = get_taxonomy($tax);
						if (isset ($tax_object->labels->singular_name)) {
							$taxLabel = $tax_object->labels->singular_name;
						} elseif (isset($tax_object->label)) {
							$taxLabel = $tax_object->label;
						}
						foreach ($terms as $term) {
							array_push($taxTerms, esc_html($term->name));
						}
					}
				} else {
					$terms = $attribute->get_options();
					foreach ($terms as $term) {
						array_push($taxTerms, esc_html($term));
					}
				}
				if (!empty($taxTerms)) {
					$attrStr .= $taxLabel . ' (' . implode($separator, $taxTerms) . '); ';
				}
			}
		} else {
			foreach ($attributes as $attribute => $slug) {
				$value = $this->getTermNameBySlug($attribute, $slug);
				$attrStr .= wc_attribute_label($attribute, $product) . ' (';
				$attrStr .= ( empty($value) ? $slug : $value ) . '); ';
			}
		}
		return $attrStr;
	}
	public function getTermNameBySlug( $taxonomy, $slug ) {
		if (empty($slug)) {
			return '';
		}
		$terms = $this->getTermsForTaxonomy($taxonomy);
		if (!isset($terms['slug'])) {
			$slugs = array();
			foreach ($terms as $term) {
				$slugs[ $term->slug ] = $term->name;
			}
			$this->taxonomies[ $taxonomy ]['slug'] = $slugs;
			return $this->getTableSetting($slugs, $slug, '');
		}
		return $this->getTableSetting($terms, $slug, '');
	}
	public function getTermsForTaxonomy( $taxonomy ) {
		if (!isset($this->taxonomies[ $taxonomy ])) {
			$terms = taxonomy_exists($taxonomy) ? get_terms($taxonomy) : array();
			$this->taxonomies[ $taxonomy ]['all'] = ( $terms && ! is_wp_error($terms) ? $terms : array() );
		}
		return $this->taxonomies[ $taxonomy ]['all'];
	}
	
	public function prepareGeneration( $task ) {
		if (!WaicUtils::isWooCommercePluginActivated()) {
			WaicFrame::_()->pushError(esc_html__('You need to install and activate WooCommerce plugin', 'ai-copilot-content-generator'));
			return false;
		}
		$params = WaicUtils::getArrayValue($task, 'params', array(), 2);
		if (empty($params)) {
			WaicFrame::_()->pushError(esc_html__('Tasks parameters empty', 'ai-copilot-content-generator'));
			return false;
		}
		$taskId = $task['id'];
		$common = WaicUtils::getArrayValue($params, 'common', array(), 2);
		$fields = WaicUtils::getArrayValue($params, 'fields', array(), 2);
		$promptData = WaicUtils::getArrayValue($common, 'prompt_data', array(), 2);
		//$attibutes = in_array('attributes', $promptData) ? $this->getAttributesList(false) : false;
		$customs = in_array('custom', $promptData) ? $this->getAttributesList(true) : false;
		$topics = array();
		$vars = array();
		$varDescriptions = false;
		foreach ($fields as $field => $data) {
			$vars['prompt_' . $field] = 'product_' . $field;
			if ('description' == $field && WaicUtils::getArrayValue($data, 'variations', 0, 1) == 1) {
				$varDescriptions = true;
				$vars['prompt_descriptionvars'] = 'variation_description';
				$params['fields']['descriptionvars'] = $data;
			}
		}
		$vars['pub_mode'] = ( 'now' == WaicUtils::getArrayValue($common, 'publish') ? 1 : 0 );
		$params['without_topic'] = 1;
		$needDesc = in_array('description', $promptData);
		$needAttr = in_array('attributes', $promptData);
		
		
		$reviews = WaicUtils::getArrayValue($fields, 'reviews', array(), 2);
		$needReview = !empty($reviews);
		if ($needReview) {
			$dbFormat = WaicUtils::getCurrentDateTimeFormatDB();
			$reviewUsers = WaicUtils::getArrayValue($reviews, 'users', array(), 2);
			$reviewUsersCnt = count($reviewUsers);
			if (WaicUtils::getArrayValue($reviews, 'count_mode', 'fixed') == 'fixed') {
				$minNum = WaicUtils::getArrayValue($reviews, 'count', 3, 1);
				$maxNum = $minNum;
			} else {
				$minNum = WaicUtils::getArrayValue($reviews, 'count_from', 1, 1);
				$maxNum = WaicUtils::getArrayValue($reviews, 'count_to', 5, 1);
			}
			if ($minNum < 1) {
				$minNum = 1;
			}
			if ($maxNum < $minNum) {
				$maxNum = $minNum;
			}
			$reviewNums = array((int) $minNum, (int) $maxNum);
			if (WaicUtils::getArrayValue($reviews, 'rate_mode', 'fixed') == 'fixed') {
				$minRate = WaicUtils::getArrayValue($reviews, 'rate', 5, 1);
				$maxRate = $minRate;
			} else {
				$minRate = WaicUtils::getArrayValue($reviews, 'rate_from', 3, 1);
				$maxRate = WaicUtils::getArrayValue($reviews, 'rate_to', 5, 1);
			}
			if ($minRate < 1) {
				$minRate = 1;
			}
			if ($maxRate > 5) {
				$maxRate = 5;
			}
			if ($maxRate < $minRate) {
				$maxRate = $minRate;
			}
			$reviewRates = array((int) $minRate, (int) $maxRate);
			$dt = WaicUtils::getTimestamp();
			if (WaicUtils::getArrayValue($reviews, 'date_mode', 'fixed') == 'fixed') {
				$dd = WaicUtils::getArrayValue($reviews, 'date');
				$minDate = empty($dd) ? $dt : WaicUtils::getTimestampFrom($dd);
				$maxDate = $minDate;
			} else {
				$from = WaicUtils::getArrayValue($reviews, 'date_from');
				$to = WaicUtils::getArrayValue($reviews, 'date_to');
				$minDate = empty($from) ? $dt : WaicUtils::getTimestampFrom($from);
				$maxDate = empty($to) ? $dt : WaicUtils::getTimestampFrom($to);
			}
			if ($maxDate < $minDate) {
				$maxDate = $minDate;
			}
			$reviewDates = array($minDate, $maxDate);
		}

		$products = WaicUtils::getArrayValue($params, 'posts', array(), 2);
		
		foreach ($products as $p) {
			$productId = isset($p[0]) ? trim($p[0]) : '';
			if (empty($productId)) {
				continue;
			}
			
			$productObj = wc_get_product($productId);
			if (!$productObj) {
				continue;
			}
			$topic = isset($p[1]) ? trim($p[1]) : '';
			$keywords = isset($p[2]) ? trim($p[2]) : '';
			$postVars = array(
				'post_id' => $productId,
				'product_name' => in_array('title', $promptData) ? $productObj->get_title() : '',
				'product_description' => $needDesc ? $productObj->get_description() : '',
				'product_excerpt' => in_array('excerpt', $promptData) ? $productObj->get_short_description() : '',
				'product_categories' => in_array('categories', $promptData) ? $this->getTaxonomyTermsList($productId, 'product_cat') : '',
				'product_tags' => in_array('tags', $promptData) ? $this->getTaxonomyTermsList($productId, 'product_tag') : '',
				'product_attributes' => $needAttr ? $this->getAttributesValuesList($productObj) : '',
				'custom_fields' => in_array('custom', $promptData) ? $this->getCustomValuesList($productId, $customs) : '',
			);
			if ($varDescriptions) {
				$i = 0;
				if ($productObj->is_type('variable')) {
					$productVars = $productObj->get_available_variations();
					$variations = array();
					foreach ($productVars as $variation) {
						$varId = (int) $variation['variation_id'];
						//$variationObj = $varId ? new WC_Product_variation($varId) : false;
						if ($varId) {
							$i++;
							$variations[$i] = $varId;
							$attrs = '';
							if ($needAttr) {
								foreach ($variation['attributes'] as $key => $value) {
									$taxonomy = str_replace('attribute_', '', $key);
									$term = get_term_by('slug', $value, $taxonomy);
									$attrs .= wc_attribute_label($taxonomy) . ' (' . ( $term ? $term->name : __('Any', 'ai-copilot-content-generator') ) . '); ';
								}
							}
							$postVars['variation_description' . $i] = $needDesc ? $variation['variation_description'] : '';
							$postVars['variation_attributes' . $i] = $attrs;
						}
					}
					$postVars['variations'] = $variations;
				}
				$postVars['cnt_descriptionvars'] = $i;
			}
			if ($needReview) {
				$cntReviews = rand($reviewNums[0], $reviewNums[1]);
				$postVars['cnt_reviews'] = $cntReviews;
				if (!empty($cntReviews)) {
					$reviewVars = array();
					for ($i = 1; $i <= $cntReviews; $i++) {
						$rate = rand($reviewRates[0], $reviewRates[1]);
						$reviewVars[$i] = array(
							'user' => $reviewUsersCnt ? WaicUtils::getArrayValue($reviewUsers, rand(1, $reviewUsersCnt) - 1, 0) : 0,
							'rate' => $rate,
							'date' => WaicUtils::getFormatedDateTimeDB(rand($reviewDates[0], $reviewDates[1]), $dbFormat),
						);
						$postVars['star_rating' . $i] = $rate;
					}
					$postVars['reviews'] = $reviewVars;
				}
			}
			$topics[] = array($topic, $keywords, array_merge($postVars, $vars));
		}
		$params['bulk'] = array('topics' => $topics);
		
		return WaicFrame::_()->getModule('postscreate')->getModel()->prepareGeneration($task, false, $params);
	}
	public function doGeneration( $task, $aiProvider ) {
		if (!WaicUtils::isWooCommercePluginActivated()) {
			return array('status' => 7, 'message' => esc_html__('You need to install and activate WooCommerce plugin', 'ai-copilot-content-generator'));
		}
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
		if (!WaicUtils::isWooCommercePluginActivated()) {
			WaicFrame::_()->pushError(esc_html__('You need to install and activate WooCommerce plugin', 'ai-copilot-content-generator'));
			return false;
		}
		$pcModel = WaicFrame::_()->getModule('postscreate')->getModel();
		if (!is_array($publish)) {
			if ('all' == $publish) {
				$publish = array();
				$posts = $pcModel->setSelectFields('id')->setWhere(array('task_id' => $taskId, 'status' => 3, 'post_id' => 0))->getFromTbl();
				if ($posts && is_array($posts)) {
					foreach ($posts as $post) {
						$publish[] = $post['id'];
					}
				}
			} else {
				$publish = array();
			}
		}

		foreach ($publish as $id) {
			$postData = $pcModel->getTaskResults($taskId, $id);
			if (empty($postData) || !empty($postData['post_id'])) {
				continue;
			}
			if (!$pcModel->canPostPublish($postData['status'])) {
				continue;
			}
			$results = $postData['results'];
			$params = $postData['params'];
			//$feature = WaicUtils::getArrayValue($params, 'feature', 'postscreate');
			$productId = WaicUtils::getArrayValue($params, 'post_id', 0, 1);
			$productObj = wc_get_product($productId);
			if (!$productObj) {
				continue;
			}
			//$post = array();
			$attId = 0;
			$imgAlt = '';
			$needUpdate = false;
			$title = '';
			foreach ($results as $field => $data) {
				if (empty($data)) {
					continue;
				}
				switch ($field) {
					case 'title':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1) {
							$title = htmlspecialchars_decode(WaicUtils::getArrayValue($data, 'r', 'New post'), ENT_QUOTES);
							$productObj->set_name($title);
							$needUpdate = true;
						}
						break;
					case 'description':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1) {
							$productObj->set_description(htmlspecialchars_decode(WaicUtils::getArrayValue($data, 'r'), ENT_QUOTES));
							$needUpdate = true;
						}
						break;
					case 'descriptionvars':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1 && is_array($data['r'])) {
							$variations = WaicUtils::getArrayValue($params, 'variations', array(), 2);
							foreach ($data['r'] as $n => $d) {
								if (WaicUtils::getArrayValue($d, 's', 0, 1) == 1 && !empty($d['r']) && !empty($variations[$n])) {
									$varObj = wc_get_product((int) $variations[$n]);
									if ($varObj) {
										$varObj->set_description(htmlspecialchars_decode(WaicUtils::getArrayValue($d, 'r'), ENT_QUOTES));
										$varObj->save();
									}
								}
							}
						}
						break;
					case 'excerpt':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1) {
							$productObj->set_short_description(htmlspecialchars_decode(WaicUtils::getArrayValue($data, 'r'), ENT_QUOTES));
							$needUpdate = true;
						}
						break;
					case 'categories':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1) {
							$termsIds = $pcModel->createTaxonomies(WaicUtils::getArrayValue($data, 'r'), 'product_cat');
							if (!empty($termsIds)) {
								wp_set_post_terms($productId, $termsIds, 'product_cat', WaicUtils::getArrayValue($params, 'categories_append', 0, 1) == 1);
							}
						}
						break;
					case 'tags':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1) {
							$termsIds = $pcModel->createTaxonomies(WaicUtils::getArrayValue($data, 'r'), 'product_tag');
							if (!empty($termsIds)) {
								wp_set_post_terms($productId, $termsIds, 'product_tag', WaicUtils::getArrayValue($params, 'tags_append', 0, 1) == 1);
							}
						}
						break;
					case 'image':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1 && !empty($data['r'])) {
							//$attId = $this->saveImage(htmlspecialchars_decode($data['r'], ENT_QUOTES), $post['post_title']);
							$attId = WaicUtils::getArrayValue($data, 'r', 0, 1);
						}
						break;
					case 'image_alt':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1 && !empty($data['r'])) {
							$imgAlt = WaicUtils::getArrayValue($data, 'r', '');
						}
						break;
					case 'reviews':
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1 && is_array($data['r'])) {
							$reviews = WaicUtils::getArrayValue($params, 'reviews', array(), 2);
							foreach ($data['r'] as $n => $d) {
								if (WaicUtils::getArrayValue($d, 's', 0, 1) == 1 && !empty($d['r'])) {
									$review = WaicUtils::getArrayValue($reviews, $n, array(), 2);
									$userId = WaicUtils::getArrayValue($review, 'user', 0, 1);
									$user = empty($userId) ? false : get_userdata($userId);
									$reviewId = wp_insert_comment(array(
										'comment_post_ID' => $productId,
										'comment_author' => $user ? $user->display_name : '',
										'comment_author_email' => $user ? $user->user_email : '',
										'comment_author_url' => '',
										'comment_content' => WaicUtils::getArrayValue($d, 'r', ''),
										'comment_type' => 'review',
										'comment_parent' => 0,
										'user_id' => ( (int) $userId ),
										'comment_date' => WaicUtils::getArrayValue($review, 'date'),
										'comment_approved' => 1,
									));
									update_comment_meta($reviewId, 'rating', WaicUtils::getArrayValue($review, 'rate', 5, 1));
								}
							}
						}
						break;
					default:
						if (WaicUtils::getArrayValue($data, 's', 0, 1) == 1 && strpos($field, 'custom-') === 0) {
							$slug = str_replace('custom-', '', $field);
							$termsIds = $pcModel->createTaxonomies(WaicUtils::getArrayValue($data, 'r'), $slug, '');
							if (!empty($termsIds)) {
								wp_set_post_terms($productId, $termsIds, $slug, true);
							}
						}
						break;
				}
			}
			if ($needUpdate) {
				$productObj->save();
			}
			if (empty($title)) {
				$title = $productObj->get_title();
			}
			if (!empty($attId)) {
				$attUpd = wp_update_post(
					array(
						'ID' => $attId,
						'post_title' => $title,
						'post_content' => $title,
						'post_excerpt' => $title,
					)
				);
				if (is_wp_error($attUpd)) {
					$attId = 0;
				} else {
					update_post_meta($productId, '_thumbnail_id', $attId);
				}
			} else if (!empty($imgAlt)) {
				$attId = (int) get_post_meta($productId, '_thumbnail_id', true);
			}
			
			if (!empty($attId)) {
				update_post_meta($attId, '_wp_attachment_image_alt', empty($imgAlt) ? $title : $imgAlt);
			}
			if (!$pcModel->updateResults($id, array('status' => 4))) {
				return false;
			}
		}
		return true;
	}
}
