<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicEmbeddingsModel extends WaicModel {
	public $vectorModel = null;
	public $maxChunk = 8191;
	
	public function getDbVectors( $k = null ) {
		$vectors = array(
			'pinecone' => 'Pinecone',
			'qdrant4' => 'Qdrant4',
		);
		return is_null($k) ? $vectors : ( isset($vectors[$k]) ? $vectors[$k] : '' );
	}
	public function getEmbedModels( $k = null ) {
		$models = array(
			'text-embedding-3-small' => 'text-embedding-3-small',
			'text-embedding-3-large' => 'text-embedding-3-large',
			'text-embedding-ada-002' => 'text-embedding-ada-002',
		);
		return is_null($k) ? $models : ( isset($models[$k]) ? $models[$k] : '' );
	}
	public function controlParameters( $params ) {
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');

		$datasets = WaicUtils::getArrayValue($params, 'datasets', array(), 2);
		if (empty($datasets)) {
			WaicFrame::_()->pushError($e . ': ' . __('Dataset selection', 'ai-copilot-content-generator'));
			return false;
		}
		$model = WaicUtils::getArrayValue($params, 'model');
		if (empty($this->getEmbedModels($model))) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('Base model', 'ai-copilot-content-generator'));
			return false;
		}
		$chunk = WaicUtils::getArrayValue($params, 'chunk', 0, 1);
		if (empty($chunk)) {
			WaicFrame::_()->pushError($e . ': ' . __('Chunk Size', 'ai-copilot-content-generator'));
			return false;
		}
		$overlap = WaicUtils::getArrayValue($params, 'overlap', 0, 1);
		if (empty($overlap)) {
			WaicFrame::_()->pushError($e . ': ' . __('Chunk Overlap', 'ai-copilot-content-generator'));
			return false;
		}
		
		return $this->controlDBParameters($params);
	}
	
	public function controlDBParameters( $params, $test = false ) {
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		
		$vector = WaicUtils::getArrayValue($params, 'vector');
		if (empty($this->getDbVectors($vector))) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('Vector DB', 'ai-copilot-content-generator'));
			return false;
		}
		$vectorModel = $this->getModule()->getModel($vector);
		if (!$vectorModel) {
			WaicFrame::_()->pushError(esc_html__('Not supported Vector DB', 'ai-copilot-content-generator'));
			return false;
		}
		$params = WaicUtils::getArrayValue($params, $vector, array(), 2);
		return $vectorModel->controlParameters($params, $test);
	}
	
	public function connectToVectorDB( $params ) {
		return $this->controlDBParameters($params, true);
	}
	
	public function prepareGeneration( $embed ) {
		$id = $embed['id'];
		
		$params = WaicUtils::getArrayValue($embed, 'params', array(), 2);
		if (empty($params)) {
			WaicFrame::_()->pushError(esc_html__('Embedding parameters empty', 'ai-copilot-content-generator'));
			return false;
		}
		$datasets = WaicUtils::getArrayValue($params, 'datasets', array(), 2);
		
		if (empty($datasets) || !is_array($datasets)) {
			WaicFrame::_()->pushError(esc_html__('Datasets data not found', 'ai-copilot-content-generator'));
			return false;
		}
		$maxChunk = WaicUtils::getArrayValue($params, 'chunk', 0, 1);
		if ($maxChunk < 50) {
			$maxChunk = 50;
		} else if ($maxChunk > $this->maxChunk) {
			$maxChunk = $this->maxChunk;
		}
		$overlap = WaicUtils::getArrayValue($params, 'overlap', 0, 1);
		if ($overlap > $maxChunk / 3) {
			$overlap = floor($maxChunk / 3);
		}
		$overChunk = $maxChunk + $overlap;
		if ($overChunk > $this->maxChunk) {
			$overChunk = $this->maxChunk;
		}
		$dataModel = $this->getModule()->getModel('dsdata');
		$chunksModel = $this->getModule()->getModel('emchunks');
		$chunksModel->createTable();
		
		$encoding = 'cl100k_base';
		$cnt = 0;
		foreach ($datasets as $dsId) {
			$data = $dataModel->getData($dsId);
			if ($data) {
				$text = '';
				$chunks = array();
				foreach ($data as $paar) {
					if (!empty($paar['prompt'])) {
						$text .= $paar['prompt'] . ' ';
					}
				}
				if (!empty($text)) {
					$sentences = explode('.', $text);
					/*if (empty($sentences)) {
						continue;
					}*/
					
					$tokens = 0;
					$cTokens = 0;
					$oTokens = 0;
					$chunk = '';
					$overlap = '';
					foreach ($sentences as $sentence) {
						$s = trim($sentence);
						if (strlen($s) <= 1) {
							continue;
						}
						$s .= '.';
						$end = false;
						$tokens = WaicUtils::calcTokensByEncoding($encoding, $s);
						$cTokens += $tokens;
						if ($cTokens < $maxChunk) {
							$chunk .= $s;
						} else if ($cTokens < $overChunk) {
							$chunk .= $s;
							$overlap .= $s;
							$oTokens += $tokens;
						} else if (empty($chunk)) {
							$chunk .= $s;
						} else {
							$chunks[] = array($chunk, $cTokens - $tokens);
							$chunk = $overlap . $s;
							$overlap = '';
							$cTokens = $oTokens + $tokens;
							$oTokens = 0;
							$end = true;
						}
					}
					if (!$end) {
						$chunks[] = array($chunk, $cTokens);
					}
				}
				if (!empty($chunks)) {
					$chunksModel->createChunks($id, $chunks);
					$cnt += count($chunks);
				}
			}
		}
		return $cnt;
	}
	public function getEmbedAiProvider( $embed ) {
		$apiOptions = array('engine' => $embed['engine'], 'model' => $embed['model']);
		$aiProvider = WaicFrame::_()->getModule('workspace')->getModel('aiprovider')->getInstance($apiOptions);
		if (!$aiProvider) {
			return false;
		}
		$aiProvider->init();
		if (!$aiProvider->setApiOptions($apiOptions)) {
			return false;
		}
		$aiProvider->setFeature('training');
		return $aiProvider;
	}
	public function searchEmbedding( $embed, $txt ) {
		$embedText = '';
		$aiProvider = $this->getModule()->getModel('embeddings')->getEmbedAiProvider($embed);
		if (!$aiProvider) {
			return $embedText;
		}
		$aiProvider->setSaveError(false);
		
		$vectors = array();
		$result = $aiProvider->sendEmbeddings(array('input' => $txt));
		if (empty($result['error'])) {
			if (isset($result['data']) && is_array($result['data'])) { 
				foreach($result['data'] as $embedding) {
					if (isset($embedding->embedding) && is_array($embedding->embedding)) { 
						$vectors = array_merge($vectors, $embedding->embedding);
					}
				}
			}
		}
		if (!empty($vectors)) {
			$vector = WaicUtils::getArrayValue($embed, 'vector');
			$vectorModel = $this->getModule()->getModel($vector);
			if ($vectorModel) {
				$params = WaicUtils::getArrayValue($embed, 'params', array(), 2);
				if ($vectorModel->controlParameters(WaicUtils::getArrayValue($params, $vector, array(), 2), true)) {
					$result = $vectorModel->searchForVectors($vectors);
					$embedText = empty($result) ? '' : $result;
				}
			}
		}
		
		return $embedText;
	}
}
