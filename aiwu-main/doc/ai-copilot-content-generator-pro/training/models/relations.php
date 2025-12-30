<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class WaicRelationsModel extends WaicModel {
	public function __construct() {
		$this->_setTbl('relations');
	}
	public function saveData( $objId, $dsIds ) {
		$objId = (int) $objId;
		$dsIds = WaicUtils::controlNumericValues($dsIds);
		
		$this->delete(array('obj_id' => $objId));

		$query = '';
		foreach ($dsIds as $id) {
			$query .= '(' . $objId . ',' . $id . '),';
		}
		if (!empty($query)) {
			WaicDb::query('INSERT INTO @__relations (obj_id, ds_id) VALUES ' . substr($query, 0, -1));
		}
		return true;
	}
	public function getDatasetsIds( $objId ) {
		$objId = (int) $objId;
		return $this->setSelectFields('ds_id')->setWhere(array('obj_id' => $objId))->getFromTbl(array('return' => 'col'));
	}
	public function getModelsIds( $dsId ) {
		$dsId = (int) $dsId;
		return $this->setSelectFields('obj_id')->setWhere(array('ds_id' => $dsId))->getFromTbl(array('return' => 'col'));
	}
	public function clearData( $objId ) {
		$objId = (int) $objId;
		$this->delete(array('obj_id' => $objId));
		return true;
	}
}