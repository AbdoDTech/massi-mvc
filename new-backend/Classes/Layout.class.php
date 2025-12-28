<?php

class Layout extends MysqliConnect {

	public function selectLayout($condition = null){
		$result = $this->select('*','lay_out', "fetch", $condition);
		return $result;
	}
}