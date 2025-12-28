<?php

class Partners extends MysqliConnect {
	public function selectPartners($condition){
		$result = $this->select('*','partners', 'fetchAll', $condition);
		return $result;
	}
}