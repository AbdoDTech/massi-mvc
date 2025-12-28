<?php

class Partners extends MysqliConnect {
	public function selectPartners($condition){
		$this->query('*','partners',$condition);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}
}