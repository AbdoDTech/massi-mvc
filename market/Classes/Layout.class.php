<?php

class Layout extends MysqliConnect {

	public function selectLayout($condition = null){
		$this->query('*','lay_out',$condition);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}
}