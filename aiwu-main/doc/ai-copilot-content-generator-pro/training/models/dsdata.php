<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicDsdataModel extends WaicModel {
	public function __construct() {
		$this->_setTbl('ds_data');
	}
	public function saveData( $dsId, $insert, $delete = array() ) {
		$dsId = (int) $dsId;
		
		if (!empty($delete)) {
			$query = 'DELETE FROM @__ds_data WHERE ds_id=' . $dsId;
			if (is_array($delete)) {
				$query .= ' AND id IN (' . implode(',', WaicUtils::controlNumericValues($delete)) . ')';
			}
			WaicDb::query($query);
		}
		
		$query = '';
		foreach ($insert as $data) {
			$query .= '(' . $dsId . ",'" . esc_sql(WaicUtils::getArrayValue($data, 0)) . "','" . esc_sql(WaicUtils::getArrayValue($data, 1)) . "'," . WaicUtils::getArrayValue($data, 2, 0, 1) . '),';
		}
		if (!empty($query)) {
			WaicDb::query('INSERT INTO @__ds_data (ds_id, prompt, completion, obj_id) VALUES ' . substr($query, 0, -1));
		}
		

		return true;
	}
	public function getData( $dsId ) {
		$dsId = (int) $dsId;
		return $this->setWhere(array('ds_id' => $dsId))->getFromTbl();
	}
	public function clearData( $dsId ) {
		$dsId = (int) $dsId;
		$this->delete(array('ds_id' => $dsId));
		return true;
	}
}