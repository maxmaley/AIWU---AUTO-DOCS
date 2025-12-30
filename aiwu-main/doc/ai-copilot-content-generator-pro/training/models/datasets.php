<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicDatasetsModel extends WaicModel {
	protected $taxonomies = array();
	
	public function __construct() {
		$this->_setTbl('datasets');
	}
	public function getStatuses( $k = null ) {
		$statuses = array(
			0 => __('New', 'ai-copilot-content-generator'),
			1 => __('Waiting', 'ai-copilot-content-generator'),
			2 => __('Processing', 'ai-copilot-content-generator'),
			3 => __('Ready', 'ai-copilot-content-generator'),
			4 => __('In Use', 'ai-copilot-content-generator'),
			7 => __('Error', 'ai-copilot-content-generator'),
			8 => __('Pause', 'ai-copilot-content-generator'),
			9 => __('Canceled', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $statuses : ( isset($statuses[$k]) ? $statuses[$k] : '' );
	}
	public function getSources( $k = null ) {
		$sources = array(
			0 => __('Text Input', 'ai-copilot-content-generator'),
			1 => __('Upload File', 'ai-copilot-content-generator'),
			2 => __('Site Content', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $sources : ( isset($sources[$k]) ? $sources[$k] : '' );
	}
	public function getFormats( $k = null ) {
		$formats = array(
			0 => __('Raw Text', 'ai-copilot-content-generator'),
			1 => __('Prompt → Completion', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $formats : ( isset($formats[$k]) ? $formats[$k] : '' );
	}
	public function getSeparators( $k = null ) {
		$separators = array(
			',' => __('Comma', 'ai-copilot-content-generator'),
			';' => __('Semicolon', 'ai-copilot-content-generator'),
			':' => __('Colon', 'ai-copilot-content-generator'),
			'\t' => __('Tab', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $separators : ( isset($separators[$k]) ? $separators[$k] : '' );
	}
	public function getContentTypes( $k = null ) {
		$types = array(
			'post' => __('WordPress Post', 'ai-copilot-content-generator'),
			'page' => __('WordPress Page', 'ai-copilot-content-generator'),
		);
		if (WaicUtils::isWooCommercePluginActivated()) {
			$types['product'] = __('WooCommerce Product', 'ai-copilot-content-generator');
		}
		return is_null($k) ? $types : ( isset($types[$k]) ? $types[$k] : '' );
	}
	public function getProductFields( $k = null ) {
		$fields = array(
			'title' => __('Product Name', 'ai-copilot-content-generator'),
			'desc' => __('Product Description', 'ai-copilot-content-generator'),
			'short' => __('Short Description', 'ai-copilot-content-generator'),
			'tags' => __('Product Tags', 'ai-copilot-content-generator'),
			'cats' => __('Product Categories', 'ai-copilot-content-generator'),
			'sku' => __('SKU', 'ai-copilot-content-generator'),
			'attrs' => __('Attributes', 'ai-copilot-content-generator'),
			'price' => __('Price', 'ai-copilot-content-generator'),
			'status' => __('Stock Status', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $fields : ( isset($fields[$k]) ? $fields[$k] : '' );
	}
	public function getPostFields( $k = null ) {
		$fields = array(
			'title' => __('Post Title', 'ai-copilot-content-generator'),
			'content' =>  __('Post Content (Body)', 'ai-copilot-content-generator'),
			'excerpt' => __('Post Excerpt', 'ai-copilot-content-generator'),
			'tags' => __('Post Tags', 'ai-copilot-content-generator'),
			'cats' => __('Post Categories', 'ai-copilot-content-generator'),
			'author' => __('Author Name', 'ai-copilot-content-generator'),
			'date' => __('Publish Date', 'ai-copilot-content-generator'),
		);
		return is_null($k) ? $fields : ( isset($fields[$k]) ? $fields[$k] : '' );
	}
	public function getDataset( $id ) {
		$id = (int) $id;
		if (empty($id)) {
			return array();
		}
		$dataset = $this->getById($id);
		if ($dataset) {
			$dataset['params'] = WaicUtils::jsonDecode($dataset['params']);
		}
		return $dataset;
	}
	public function getDatasetsList( $format, $status ) {
		$where = array();
		if (false !== $format) {
			$where['format'] = (int) $format;
		}
		if (false !== $status) {
			$where['status'] = (int) $status;
		}
		$datasets = $this->setSelectFields('id, title')->setWhere($where)->getFromTbl();
		$list = array();
		if ($datasets && is_array($datasets)) {
			foreach ($datasets as $d) {
				$list[$d['id']] = $d['title'];
			}
		}
		return $list;
	}
	public function getDatasetsPage( $params ) {
		$length = WaicUtils::getArrayValue($params, 'length', 10, 1);
		$start = WaicUtils::getArrayValue($params, 'start', 0, 1);

		$order = WaicUtils::getArrayValue($params, 'order', array(), 2);
		$orderBy = 0;
		$sortOrder = 'DESC';
		$orders = array('id', 'id', 'title', 'source', 'format', 'tokens', 'status');
		if (isset($order[0])) {
			$orderBy = WaicUtils::getArrayValue($order[0], 'column', $orderBy, 1);
			$sortOrder = WaicUtils::getArrayValue($order[0], 'dir', $sortOrder);
		}

		// Get total pages count for current request
		$totalCount = $this->getCount(array('clear' => array('selectFields')));
		if ($length > 0) {
			if ($start >= $totalCount) {
				$start = 0;
			}
			$this->setLimit($start . ', ' . $length);
		}
		if (!isset($orders[$orderBy])) {
			$orderBy = 6;
		}

		$this->setOrderBy($orders[$orderBy])->setSortOrder($sortOrder);
		$datasets = $this->getFromTbl();
		
		$rows = array();
		
		if (!empty($datasets)) {
			$module = WaicFrame::_()->getModule('training');
			$sources = $this->getSources();
			$statuses = $this->getStatuses();
			$formats = $this->getFormats();
			$models = $module->getModel('training')->getModelsList(false, false);
			$relations = $module->getModel('relations');
			$labels = array(__('Fine-tuned', 'ai-copilot-content-generator'), __('Embedding', 'ai-copilot-content-generator'));
			foreach ($datasets as $dataset) {
				$id = $dataset['id'];
				$status = $dataset['status'];
				$source = $dataset['source'];
				$format = $dataset['format'];
				$url = esc_url($module->getTrainingUrl('ds', $id));
				$mIds = $relations->getModelsIds($id);
				$ft = '';
				$em = '';
				foreach ($mIds as $mId) {
					$ft .= ( isset($models[0][$mId]) ? $models[0][$mId] . ', ' : '');
					$em .= ( isset($models[1][$mId]) ? $models[1][$mId] . ', ' : '');
				}
				$list = ( empty($ft) ? '' : $labels[0] . ': ' . substr($ft, 0, -2) );
				$list .= ( empty($list) || empty($em) ? '' : '; ' ) . ( empty($em) ? '' : $labels[1] . ': ' . substr($em, 0, -2) );
				if (!empty($list)) {
					$status = 4;
				}
				$rows[] = array(
					'<input type="checkbox" class="waicCheckOne" data-id="' . $id . '" data-type="' . $format . '">',
					$id,
					'<a href="' . $url . '" class="waic-edit-link">' . ( empty($dataset['title']) ? '???' : $dataset['title'] ) . '</a>',
					( empty($sources[$source]) ? '???' : $sources[$source] ),
					( empty($formats[$format]) ? '???' : $formats[$format] ),
					$dataset['tokens'],
					$statuses[$status],
					$list,
				);
			}
		}
		return array(
			'data' => $rows,
			'total' => $totalCount,
		);
	}
	public function controlParameters( $params, &$error = '' ) {
		$source = WaicUtils::getArrayValue($params, 'source', 0, 1);
		
		$data = WaicUtils::getArrayValue($params, 'source' . $source, array(), 2);
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		if (empty($data)) {
			$error = $e;
			return false;
		}
		if (2 == $source) {
			$posts = WaicUtils::getArrayValue($data, 'posts');
			if (empty($posts)) {
				$error = $e . ': ' . __('Choose content', 'ai-copilot-content-generator');
				return false;
			}
		} else {
			$format = WaicUtils::getArrayValue($data, 'format', 0, 1);
			if (0 == $format) {
				$prompts = WaicUtils::getArrayValue($data, 'data_prompt');
			} else {
				$prompts = ( isset($data['data']) ? json_decode(stripslashes($data['data'])) : false );
			}
			if (empty($prompts)) {
				$error = $e . ': ' . ( 0 == $format ? __('Input text', 'ai-copilot-content-generator') : __('Input data', 'ai-copilot-content-generator') );
				return false;
			}
		}
		return true;
	}
	public function convertParameters( $params, $toDB = true ) {
		$source = WaicUtils::getArrayValue($params, 'source', 0, 1);
		$data = WaicUtils::getArrayValue($params, 'source' . $source, array(), 2);
		$sources = $this->getSources();
		foreach( $sources as $key => $d ) {
			unset($params['source' . $key]);
		}
		$params = array_merge($params, $data);
		if ($toDB) {
			if (isset($params['data'])) {
				$params['data'] = json_decode(stripslashes($params['data']));
			}
			if (isset($params['del_ids'])) {
				$params['del_ids'] = json_decode(stripslashes($params['del_ids']));
			}
			if (isset($params['posts'])) {
				$params['posts'] = json_decode(stripslashes($params['posts']));
			}
			unset($params['waicDataList_length'], $params['waicPostsList_length']);
			if (2 == $source) {
				$params['api'] = array('engine' => 'open-ai', 'model' => WaicUtils::getArrayValue($params, 'api_model'));
			}
		}
		return $params;
	}
	public function createDataset( $params, $status = 3 ) {
		$title = sanitize_text_field(WaicUtils::getArrayValue($params, 'ds_title'));
		if (empty($title)) {
			$title = 'Dataset ' . gmdate('Y-m-d-h-i-s');
		}
		$source = WaicUtils::getArrayValue($params, 'source', 0, 1);
		$format = WaicUtils::getArrayValue($params, 'format', 0, 1);
		if (0 == $format) {
			$data = array(array(WaicUtils::getArrayValue($params, 'data_prompt'), ''));
		} else {
			$data = WaicUtils::getArrayValue($params, 'data', array(), 2);
		}
		unset($params['ds_title'], $params['data'], $params['data_prompt']);
		
		$columns = array(
			'source' => $source,
			'author' => get_current_user_id(),
			'title' => $title,
			'format' => WaicUtils::getArrayValue($params, 'format', 0, 1),
			'params' => WaicUtils::jsonEncode($params, true),
			'status' => $status,
		);

		$id = $this->insert($columns);
		if (!empty($id) && ( 2 != $source )) {
			if ($this->getModule()->getModel('dsdata')->saveData($id, $data)) {
				$tokens = $this->calcDatasetTokens($data, true);
				if (!empty($tokens)) {
					$this->updateById(array('tokens' => $tokens), $id);
				}
			}
		}

		return $id;
	}
	/*public function updateDataset( $id, $columns ) {
		$this->updateById($columns, $id);
	}*/
	public function saveDataset( $id, $params ) {
		$id = (int) $id;
		$dataset = $this->getById($id);
		if (!$dataset) {
			return $id;
		}
		$format = WaicUtils::getArrayValue($params, 'format', 0, 1);
		if (0 == $format) {
			$data = array(array(WaicUtils::getArrayValue($params, 'data_prompt'), ''));
			$dels = true;
		} else {
			$data = WaicUtils::getArrayValue($params, 'data', array(), 2);
			$dels = WaicUtils::getArrayValue($params, 'del_ids', array(), 2);
		}
		$params['format'] = $format;
		unset($params['ds_title'], $params['data'], $params['data_prompt'], $params['del_ids']);
		
		$dsModel = $this->getModule()->getModel('dsdata');
		if ($dsModel->saveData($id, $data, $dels)) {
			$data = $dsModel->getData($id);
			$params['tokens'] = $this->calcDatasetTokens($data, false);
		}
		$this->updateById($params, $id);

		return $id;
	}
	public function calcDatasetTokens( $data, $num = true ) {
		$tokens = 0;
		if (empty($data) && !is_array()) {
			return $tokens;
		}
		$encoding = 'cl100k_base';
		$keys = $num ? array(0, 1) : array('prompt', 'completion');
		//$str = '';
		foreach ($data as $dd) {
			foreach ($keys as $key) {
				if (!empty($dd[$key])) {
					$tokens += WaicUtils::calcTokensByEncoding($encoding, $dd[$key]);
				}
			}
		}

		return $tokens;
	}
	public function updateTitle( $id, $title ) {
		$id = (int) $id;
		$title = strip_tags(str_replace(array('"', "'"), array('', ''), stripslashes($title)));
		$this->updateById(array('title' => $title), $id);
		
		return $title;
	}
	public function saveFile( $files ) {
		$file = '';
		$result = array();
		
		if (empty($files['trainingfile'])) {
			WaicFrame::_()->pushError(esc_html__('Empty File', 'ai-copilot-content-generator'));
			return false;
		}
		$file = $files['trainingfile'];
		
		$extensions = $this->getModule()->supportedFormats();
		$error = WaicUtils::controlUploatedFile($file, $extensions);
		
		if (!empty($error)) {
			WaicFrame::_()->pushError($error);
			return false;
		}

		$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		$result['ext'] = $extension;
		$result['name'] = $file['name'];
		
		$fileName = uniqid('training_file_') . '.' . $extension;
		$filePath = get_temp_dir() . $fileName;
		if (!move_uploaded_file($file['tmp_name'], $filePath)) {
			WaicFrame::_()->pushError(esc_html__('Failed to save file', 'ai-copilot-content-generator'));
			return false;
		}
		$result['tmp'] = $fileName;
		$content = file_get_contents($filePath);
		
		$format = 0;
		switch ($extension) {
			case 'txt':
				break;
			case 'csv':
				$separator = WaicReq::getVar('separator');
				$result['separator'] = empty($separator) ? ';' : $separator;
				$format = 1;
				break;
			case 'json':
				$format = 1;
				break;
		}
		$result['format'] = $format;
		return $this->parseFile($result);
	}
	public function parseFile( $result, $needMapping = true ) {
		$format = WaicUtils::getArrayValue($result, 'format', 0, 1);
		$extension = WaicUtils::getArrayValue($result, 'ext', 'txt');
		
		if ('txt' == $extension) {
			$format = 0;
		}
		$file = WaicUtils::getArrayValue($result, 'tmp');
		if (empty($file)) {
			WaicFrame::_()->pushError(esc_html__('Filename not found', 'ai-copilot-content-generator'));
			return false;
		}
		$filePath = get_temp_dir() . $file;
		if (!file_exists($filePath)) {
			WaicFrame::_()->pushError(esc_html__('File not found', 'ai-copilot-content-generator'));
			return false;
		}
		
		/*$content = file_get_contents($filePath);
		if (empty($content)) {
			WaicFrame::_()->pushError(esc_html__('File is empty', 'ai-copilot-content-generator'));
			return false;
		}*/
		if (empty($format)) {
			$result['data_prompt'] = file_get_contents($filePath);
		} else {
			switch ($extension) {
				case 'csv':
					$separator = WaicUtils::getArrayValue($result, 'separator', ',');
					$data = array();
					$first = true;
					if ($needMapping) {
						$mapping = '<option value="-1"></option>';
					}
					$mPrompt = WaicUtils::getArrayValue($result, 'mapping_prompt', -1, 1, false, true);
					$mCompletion = WaicUtils::getArrayValue($result, 'mapping_completion', -1, 1, false, true);
					$skipFirst = ( $mPrompt >= 0 || $mCompletion >= 0 );
					if ($mPrompt < 0) {
						$mPrompt = 0;
					}
					if ($mCompletion < 0) {
						$mCompletion = $mPrompt + 1;
					}
					if (($handle = fopen($filePath, 'r')) !== false) {
						while (($row = fgetcsv($handle, null, $separator)) !== false) {
							if ($first) {
								if ($needMapping) {
									foreach ($row as $i => $v) {
										$mapping .= '<option value="' . $i . '">' . $v . '</option>';
									}
								}
								$first = false;
								if ($skipFirst) {
									continue;
								} 
							}
							$data[] = array(WaicUtils::getArrayValue($row, $mPrompt), WaicUtils::getArrayValue($row, $mCompletion));
							
						}
						fclose($handle);
					}
					$result['rows'] = $data;
					$result['mapping'] = $mapping;
					break;
				case 'json':
					$content = WaicUtils::jsonDecode(file_get_contents($filePath));
					$data = array();
					if ($content && is_array($content)) {
						foreach ($content as $row) {
							if (is_array($row)) {
								$paar = array();
								$cnt = 0;
								foreach ($row as $d) {
									$cnt++;
									$paar[] = is_string($d) ? $d : (string) $d;
									if ($cnt > 1) {
										break;
									}
								}
								if (count($paar) == 1) {
									$paar[] = '';
								}
								$data[] = $paar;
							}
						} 
					}
					$result['rows'] = $data;
					break;
			}
		}
		return $result;
	}
	
	public function deleteDatasets( $ids, $deleteTask = true ) {
		if (!is_array($ids)) {
			return true;
		}
		$dataModel = $this->getModule()->getModel('dsdata');
		$postsModel = $this->getModule()->getModel('dsposts');
		$tasksModel = WaicFrame::_()->getModule('workspace')->getModel('tasks');
		
		foreach ($ids as $id) {
			$id = (int) $id;
			
			$dataset = $this->getById($id);
			if (empty($dataset)) {
				continue;
			}
			if ($dataModel->clearData($id)) {
				$this->delete(array('id' => $id));
			}
			if (2 == $dataset['source']) {
				$postsModel->clearData($id);
				if ($deleteTask) {
					$taskId = $tasksModel->getTaskByParams(array('obj_id' => $id), 'id');
					if ($taskId) {
						$tasksModel->delete(array('id' => $taskId));
					}
				}
			}
		}
		return true;
	}
	public function getPrompt( $format = 0 ) {
		if (empty($format)) {
			$prompt = 'GOAL: Prepare a training dataset item of type "Raw Text". ' . PHP_EOL .
				'TASK: Convert the following content into a clean and consistent plain-text training entry. ' . PHP_EOL . PHP_EOL .
				'LIMITS: ' . PHP_EOL .
				'- Max token length: {max_length} ' . PHP_EOL . PHP_EOL .
				'INSTRUCTIONS: ' . PHP_EOL .
				'- Apply the global user instruction: "{additional_prompt}"' . PHP_EOL .
				'- Also apply this item-specific instruction: "{post_prompt}"' . PHP_EOL .
				'- Use natural language, remove formatting artifacts, and ensure readability.' . PHP_EOL . PHP_EOL .
				'OUTPUT FORMAT: ' . PHP_EOL .
				'Plain text only. No headings, markdown, or metadata. Max token length: {max_length} ' . PHP_EOL . PHP_EOL .
				'CONTENT INPUT: ' . PHP_EOL;
		} else {
			$prompt = 'TASK: Generate {count_of_qa} prompt-completion pairs from the following structured content. Each pair must represent a training example suitable for supervised fine-tuning of a language model.' . PHP_EOL . PHP_EOL .
				'LIMITS:' . PHP_EOL .
				'- Max tokens per prompt: {max_prompt} ' . PHP_EOL .
				'- Max tokens per completion: {max_completion} ' . PHP_EOL . PHP_EOL .
				'INSTRUCTIONS:' . PHP_EOL . PHP_EOL .
				'- Use the information provided below as the source.' . PHP_EOL .
				'- Each prompt should simulate a realistic input or question based on the content.' . PHP_EOL .
				'- Each completion must be a direct, informative response to the corresponding prompt.' . PHP_EOL .
				'- Apply the global instruction: "{additional_prompt}"' . PHP_EOL .
				'- Apply the item-specific instruction (if any): "{post_prompt}" ' . PHP_EOL . PHP_EOL .
				'OUTPUT FORMAT: ' . PHP_EOL .
				'Return the result as a JSON array of objects in the following format:[{"prompt":"...","completion":"..."},...' . PHP_EOL . PHP_EOL .
				'CONTENT INPUT: ' . PHP_EOL;
		}
		return $prompt;
	}
	public function prepareGeneration( $dataset ) {
		$dsId = $dataset['id'];
		
		$params = WaicUtils::getArrayValue($dataset, 'params', array(), 2);
		if (empty($params)) {
			WaicFrame::_()->pushError(esc_html__('Dataset parameters empty', 'ai-copilot-content-generator'));
			return false;
		}
		$posts = WaicUtils::getArrayValue($params, 'posts', array(), 2);
		
		if (empty($posts) || !is_array($posts)) {
			WaicFrame::_()->pushError(esc_html__('Posts list not found', 'ai-copilot-content-generator'));
			return false;
		}
		$postModel = $this->getModule()->getModel('dsposts');
		$postModel->createTable();
		
		$format = WaicUtils::getArrayValue($params, 'format', 0, 1);
		$prompt = $this->getPrompt($format);
				
		if (empty($format)) {
			$maxLength = WaicUtils::getArrayValue($params, 'max_length', 300, 1);
			if ($maxLength < 10) {
				$maxLength = 300;
			}
			$prompt = str_replace('{max_length}', $maxLength, $prompt);
		} else {
			$cntQA = WaicUtils::getArrayValue($params, 'count_qa', 3, 1);
			if ($cntQA < 1) {
				$cntQA = 3;
			}
			$prompt = str_replace('{count_of_qa}', $cntQA, $prompt);
			
			$maxPrompt = WaicUtils::getArrayValue($params, 'max_length_prompt', 100, 1);
			if ($maxPrompt < 10) {
				$maxPrompt = 100;
			}
			$prompt = str_replace('{max_prompt}', $maxPrompt, $prompt);
			
			$maxCompletion = WaicUtils::getArrayValue($params, 'max_length_completion', 300, 1);
			if ($maxCompletion < 10) {
				$maxCompletion = 300;
			}
			$prompt = str_replace('{max_completion}', $maxCompletion, $prompt);
		}
		
		$ePrompt = WaicUtils::getArrayValue($params, 'e_prompt', 0, 1);
		$addPrompt = $ePrompt ? WaicUtils::getArrayValue($params, 'prompt') : '';
		$prompt = str_replace('{additional_prompt}', $addPrompt, $prompt);
		
		$postFields = $this->getPostFields();
		
		$fields = WaicUtils::getArrayValue($params, 'post_fields', array(), 2);
		if (!empty($fields)) {
			foreach($postFields as $key => $l) {
				if (!in_array($key, $fields)) {
					unset($postFields[$key]);
				}
			}
		}
		
		$productFields = $this->getProductFields();
		$fields = WaicUtils::getArrayValue($params, 'product_fields', array(), 2);
		if (!empty($fields)) {
			foreach($productFields as $key => $l) {
				if (!in_array($key, $fields)) {
					unset($productFields[$key]);
				}
			}
		}

		$cnt = 0;
		foreach ($posts as $data) {
			$pId = isset($data[0]) ? trim($data[0]) : '';
			if (empty($pId)) {
				continue;
			}
			$itemPrompt = $prompt;
			$addPrompt = isset($data[1]) ? trim($data[1]) : '';
			$itemPrompt = str_replace('{post_prompt}', $addPrompt, $prompt);
			
			$postObj = get_post($pId);
			$postType = $postObj->post_type;
			$error = false;

			switch ($postType) {
				case 'post':
					if (isset($postFields['title'])) {
						$itemPrompt .= $postFields['title'] . ': ' . $postObj->post_title . PHP_EOL;
					}
					if (isset($postFields['content'])) {
						$itemPrompt .= $postFields['content'] . ': ' . $postObj->post_content . PHP_EOL;
					}
					if (isset($postFields['excerpt'])) {
						$itemPrompt .= $postFields['excerpt'] . ': ' . $postObj->post_excerpt . PHP_EOL;
					}
					if (isset($postFields['tags'])) {
						$itemPrompt .= $postFields['tags'] . ': ' . WaicUtils::getTaxonomyTermsList($pId, 'post_tag') . PHP_EOL;
					}
					if (isset($postFields['cats'])) {
						$itemPrompt .= $postFields['cats'] . ': ' . WaicUtils::getTaxonomyTermsList($pId, 'post_tag') . PHP_EOL;
					}
					if (isset($postFields['author'])) {
						$itemPrompt .= $postFields['author'] . ': ' . get_the_author_meta( 'display_name' , $postObj->post_author) . PHP_EOL;
					}
					if (isset($postFields['date'])) {
						$itemPrompt .= $postFields['date'] . ': ' . $postObj->post_date . PHP_EOL;
					}
					break;
				case 'product':
				case 'product_variation':
					$productObj = wc_get_product($pId);
					if (!$productObj) {
						$error = true;
						break;
					}
					if (isset($productFields['title'])) {
						$itemPrompt .= $productFields['title'] . ': ' . $productObj->get_title() . PHP_EOL;
					}
					if (isset($productFields['desc'])) {
						$itemPrompt .= $productFields['desc'] . ': ' . $productObj->get_description() . PHP_EOL;
					}
					if (isset($productFields['short'])) {
						$itemPrompt .= $productFields['short'] . ': ' . $productObj->get_short_description() . PHP_EOL;
					}
					if (isset($productFields['tags'])) {
						$itemPrompt .= $productFields['tags'] . ': ' . WaicUtils::getTaxonomyTermsList($pId, 'product_tag') . PHP_EOL;
					}
					if (isset($productFields['cats'])) {
						$itemPrompt .= $productFields['cats'] . ': ' . WaicUtils::getTaxonomyTermsList($pId, 'product_cat') . PHP_EOL;
					}
					if (isset($productFields['sku'])) {
						$itemPrompt .= $productFields['sku'] . ': ' . $productObj->get_sku() . PHP_EOL;
					}
					if (isset($productFields['attrs'])) {
						$itemPrompt .= $productFields['attrs'] . ': ' . $this->getAttributesValuesList($productObj) . PHP_EOL;
					}
					if (isset($productFields['price'])) {
						$itemPrompt .= $productFields['price'] . ': ' . $productObj->get_price_html() . PHP_EOL;
					}
					if (isset($productFields['status'])) {
						$itemPrompt .= $productFields['status'] . ': ' . $productObj->get_stock_status() . PHP_EOL;
					}
					break;
				default:
					$itemPrompt .= __('Page Title', 'ai-copilot-content-generator') . ': ' . $postObj->post_title . PHP_EOL;
					$itemPrompt .= __('Page Content', 'ai-copilot-content-generator') . ': ' . $postObj->post_content . PHP_EOL;

			}
			if (!$error && $postModel->createDSPost($dsId, $pId, $format, $itemPrompt)) {
				$cnt++;
			}
		}
		$this->updateById(array('status' => 2), $dsId);
		return $cnt;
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
}
