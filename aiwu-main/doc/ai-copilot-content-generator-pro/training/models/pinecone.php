<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicPineconeModel extends WaicModel {
	private $headers = null;
	private $apiKey = null;
	private $indexHost = null;
	private $indexNameSpace = null;
	private $timeout;
	
	
	public function init() {
		add_action('http_api_curl', array($this, 'addSettingsForPinecone'));
		return $this;
	}
	public function addSettingsForPinecone( $handle ) {
		curl_setopt($handle, CURLOPT_TIMEOUT, 200);
	}
	public function controlParameters( $params, $test = false, $create = false ) {
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		$apiKey = WaicUtils::getArrayValue($params, 'api_key');
		if (empty($apiKey)) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('API Key', 'ai-copilot-content-generator'));
			return false;
		}
		$indexHost = WaicUtils::getArrayValue($params, 'index_host');
		if (empty($indexHost)) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('Index HOST', 'ai-copilot-content-generator'));
			return false;
		}
		if ($test) {
			$this->setParameters( $apiKey, $indexHost, WaicUtils::getArrayValue($params, 'namespace'));
			return $this->getIndexStats();
		}
		
		return true;
	}
	public function setParameters( $apiKey, $indexHost, $indexNameSpace ) {
		$this->apiKey = $apiKey;
		$this->indexHost = $indexHost;
		$this->indexNameSpace = $indexNameSpace;
		$this->setHeaders();
	}
	
	public function setHeaders() {
		$this->headers = array(
			'Authorization' => 'Bearer ' . $this->apiKey,
			'Api-Key' => $this->apiKey,
			'Content-Type' => 'application/json',
		);
	}
	
	public function getIndexStats() {
		//$this->setHeaders();
		$url = $this->indexHost . '/describe_index_stats';
		$result = $this->sendRequest($url, 'POST', '');
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		
		if (!isset($result->namespaces)) {
			WaicFrame::_()->pushError(esc_html__('Index not found', 'ai-copilot-content-generator'));
			return false;
		}

		return true;
	}
	
	public function pushVectors( $vectors, $meta ) {
		$url = $this->indexHost . '/vectors/upsert';
		
		$body = array(
			'vectors' => array(
				array(
					'id' => wp_generate_uuid4(),
					'values' => $vectors,
					'metadata' => $meta, 
				),
			),
		);
		if (!empty($this->indexNameSpace)) {
			$body['namespace'] = $this->indexNameSpace;
		}
		
		$result = $this->sendRequest($url, 'POST', json_encode($body));
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		
		if (!isset($result->upsertedCount)) {
			WaicFrame::_()->pushError(esc_html__('Error by index upserting', 'ai-copilot-content-generator'));
			return false;
		}

		return true;
	}
	
	public function searchForVectors( $vectors ) {
		$url = $this->indexHost . '/query';
		
		$body = array(
			'topK' => 1, //We only want 1 record returned
			'includeValues' => false, //No need to get the full vector in the response
			'includeMetadata' => true, //Yes we want the metadata associated with the vector
			'vector' => $vectors,
		);
		if (!empty($this->indexNameSpace)) {
			$body['namespace'] = $this->indexNameSpace;
		}
		
		$result = $this->sendRequest($url, 'POST', json_encode($body));
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		$found = false;
		if (!empty($result->matches) && !empty($result->matches[0]->metadata) && !empty($result->matches[0]->metadata->text)) {
			$found = $result->matches[0]->metadata->text;
		}
		return $found;
	}

	private function sendRequest( $url, $method, $body ) {
		$options = array(
			'timeout' => $this->timeout,
			'headers' => $this->headers,
			'method' => $method,
			//'body' => $body,
		);
		if ('POST' == $method) {
			$options['body'] = $body;
		}
		WaicFrame::_()->saveDebugLogging(array('endpoint' => $url, 'Send request' => $options));
		/*$pause = time() - $this->lastTime;
		if ($pause < $this->sleep) {
			sleep($this->sleep - $pause);
		}*/
		$response = wp_remote_request($url, $options);
		if (is_wp_error($response)) {
			WaicFrame::_()->pushError($response->get_error_message());
			return false;
		}
		$data = wp_remote_retrieve_body($response);
		WaicFrame::_()->saveDebugLogging(array('Result from Pinecone' => $data));
		return strpos($data, '{') === false ? $data : json_decode($data);
	}
}
