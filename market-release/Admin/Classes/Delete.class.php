<?php
class Delete extends MysqliConnect {

	private function DeleteElement($table, $id_col, $id){
		$this->delete($table, $id_col, $id);
		if($this->execute()){
			return TRUE;
		}
		return FALSE;
	}

	private function removePic($table, $img){
		$image_del = unlink('../uplaod/'.$table.'/'.$img);
		return $image_del;
	}

	public function removeElement($table, $id_col, $id, $img){
		if($img == 'none'){
			$result = $this->DeleteElement($table, $id_col, $id);
		}else{
			if(!empty($img)){
				$this->removePic($table, $img);
			}
			$result = $this->DeleteElement($table, $id_col, $id);
		}
		return $result;
	}

}