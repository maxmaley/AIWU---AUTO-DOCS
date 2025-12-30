<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicQdrant4Model extends WaicModel {
	private $headers = null;
	private $apiKey = null;
	private $apiUrl = null;
	private $collection = null;
	private $timeout;
	
	
	public function init() {
		add_action('http_api_curl', array($this, 'addSettingsForQdrant4'));
		return $this;
	}
	public function addSettingsForQdrant4( $handle ) {
		curl_setopt($handle, CURLOPT_TIMEOUT, 200);
	}
	
	public function controlParameters( $params, $test = false, $create = false ) {
		$e = __('Not all required fields are specified', 'ai-copilot-content-generator');
		$apiKey = WaicUtils::getArrayValue($params, 'api_key');
		if (empty($apiKey)) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('API Key', 'ai-copilot-content-generator'));
			return false;
		}
		$apiUrl = WaicUtils::getArrayValue($params, 'api_url');
		if (empty($apiUrl)) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('API URL', 'ai-copilot-content-generator'));
			return false;
		}
		$collection = WaicUtils::getArrayValue($params, 'collection');
		if (empty($collection)) {
			WaicFrame::_()->pushError($e . ': ' . esc_html__('Collection Name', 'ai-copilot-content-generator'));
			return false;
		}
		if ($test) {
			$this->setParameters( $apiKey, $apiUrl, $collection);
			return $this->isExistCollection($create);
		}
		
		return true;
	}
	public function setParameters( $apiKey, $apiUrl, $collection ) {
		$this->apiKey = $apiKey;
		$this->apiUrl = $apiUrl;
		$this->collection = $collection;
		$this->setHeaders();
	}
	
	public function setHeaders() {
		$this->headers = array(
			'Authorization' => 'Bearer ' . $this->apiKey,
			'Api-Key' => $this->apiKey,
			'Content-Type' => 'application/json',
		);
	}
	
	public function isExistCollection( $create = false ) {
		$url = $this->apiUrl . '/collections/' . $this->collection . '/exists';
		$result = $this->sendRequest($url, 'GET', '');
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		if (!isset($result->status)) {
			WaicFrame::_()->pushError(esc_html__('Сonnection failed', 'ai-copilot-content-generator'));
			return false;
		}
		if ('error' == $result->status) {
			WaicFrame::_()->pushError(empty($result->message) ? esc_html__('Test collection failed', 'ai-copilot-content-generator') : $result->message);
			return false;
		}
		
		if ('ok' != $result->status || !isset($result->result)) {
			WaicFrame::_()->pushError(esc_html__('Сonnection failed.', 'ai-copilot-content-generator'));
			return false;
		}
		$found = !empty($result->result->exists);
		if ($create && !$found) {
			return $this->createCollection();
		}

		return true;
	}
	
	public function createCollection() {
		$url = $this->apiUrl . '/collections/' . $this->collection;
		$body = array(
			'vectors' => array(
				'size' => 1536,
				'distance' => 'Cosine',
			),
		);

		$result = $this->sendRequest($url, 'PUT', json_encode($body));
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		if (!isset($result->status)) {
			WaicFrame::_()->pushError(esc_html__('Сonnection failed', 'ai-copilot-content-generator'));
			return false;
		}
		if ('error' == $result->status) {
			WaicFrame::_()->pushError(empty($result->message) ? esc_html__('Creation collection failed', 'ai-copilot-content-generator') : $result->message);
			return false;
		}
		
		if ('ok' != $result->status || empty($result->result)) {
			WaicFrame::_()->pushError(esc_html__('Creation collection failed.', 'ai-copilot-content-generator'));
			return false;
		}

		return true;
	}
	
	public function pushVectors( $vectors, $meta ) {
		$url = $this->apiUrl . '/collections/' . $this->collection . '/points';
		
		$body = array(
			'points' => array(
				array(
					'id' => wp_generate_uuid4(),
					'vector' => $vectors,
					'payload' => $meta, 
				),
			),
		);
		
		$result = $this->sendRequest($url, 'PUT', json_encode($body));
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		if (!isset($result->status)) {
			WaicFrame::_()->pushError(esc_html__('Сonnection failed', 'ai-copilot-content-generator'));
			return false;
		}
		if ('error' == $result->status) {
			WaicFrame::_()->pushError(empty($result->message) ? esc_html__('Pushing to collection failed', 'ai-copilot-content-generator') : $result->message);
			return false;
		}
		if (!empty($result->status->error)) {
			WaicFrame::_()->pushError($result->status->error);
			return false;
		}
		if ('ok' != $result->status || empty($result->result)) {
			WaicFrame::_()->pushError(esc_html__('Pushing to collection failed.', 'ai-copilot-content-generator'));
			return false;
		}
		
		return true;
	}
	
	public function searchForVectors( $vectors ) {
		$url = $this->apiUrl . '/collections/' . $this->collection . '/points/query';
		
		$body = array(
			'vector' => $vectors,
			'limit' => 1, //We only want 1 record returned
			'with_payload' => true, //Yes we want the metadata associated with the vector
		);
		
		$result = $this->sendRequest($url, 'POST', json_encode($body));
		if (false === $result) {
			return false;
		}
		if (is_string($result)) {
			WaicFrame::_()->pushError($result);
			return false;
		}
		$found = false;
		if (!empty($result->result) && !empty($result->result->points[0]->payload->text)) {
			$found = $result->result->points[0]->payload->text;
		}
		return $found;
	}

	private function sendRequest( $url, $method, $body ) {
		$options = array(
			'timeout' => $this->timeout,
			'headers' => $this->headers,
			'method' => $method,
		);
		if ('GET' != $method) {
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
			//WaicFrame::_()->saveDebugLogging($response->get_error_message());
			return false;
		}
		$data = wp_remote_retrieve_body($response);
		WaicFrame::_()->saveDebugLogging(array('Result from Qdrant4' => $data));
		return strpos($data, '{') === false ? $data : json_decode($data);
	}
}
