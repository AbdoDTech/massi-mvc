<?php

class Category extends MysqliConnect {
	/* select categories for category page */
	public function fetchCategorys($cat = null, $sous = null){
		if($cat == null && $sous == null){
			$respons['father'] = $this->selectCategory(3);
			$condition = " WHERE cat_father = '3'";
			$respons['cats'] = $this->selectCategorys($condition);
		}elseif($cat != null && $sous == null){
			$condition = "WHERE cat_id = ".$cat." AND cat_level = 0";
			$result = $this->selectCatChildren($condition);
			if($result == 1){
				$respons['father'] = $this->selectCategory($cat);
				$condition = " WHERE cat_father = '$cat'";
				$respons['cats'] = $this->selectCategorys($condition);
			}else{
				$respons['father'] = $this->selectCategory(3);
				$condition = " WHERE cat_father = '3'";
				$respons['cats'] = $this->selectCategorys($condition);
			}
		}elseif($cat != null && $sous != null){
			$condition = "WHERE cat_id = ".$cat." AND cat_level = 0";
			$result = $this->selectCatChildren($condition);
			if($result == 1){
				$sousCat = $this->selectCategory($sous);
				if($sousCat['cat_father'] == $cat){
					$respons['father'] = $this->selectCategory($cat);
					$condition = " WHERE cat_father = '$cat'";
					$respons['cats'] = $this->selectCategorys($condition);
					$respons['sous'] = $sous;
				}else{
					$respons['father'] = $this->selectCategory($cat);
					$condition = " WHERE cat_father = '$cat'";
					$respons['cats'] = $this->selectCategorys($condition);
					$respons['sous'] = $respons['cats'][0]['cat_id'];
				}
			}else{
				$respons['father'] = $this->selectCategory(3);
				$condition = " WHERE cat_father = '3'";
				$respons['cats'] = $this->selectCategorys($condition);
			}
		}
		$cat_id = $sous == null ? $respons['cats'][0]['cat_id'] : $respons['sous'];
		$this->addNewCatView($cat_id);
		return $respons;
	}

	/* Select All categorys */
	public function selectCategorys($target, $others = null){
		$result = $this->select($target,'category','fetchAll',$others);
		return $result;
	}

	/* Select One category */
	public function selectCategory($id = null){
		$my_raquest = ' WHERE cat_id = ' . $id . '';
		$result = $this->select('*','category','fetch',$my_raquest);
		return $result;
	}

	/* Select category children */
	public function selectCatChildren($others = null){
		$result = $this->select('*','category','rowCount',$others);
		return $result;
	}

	public function addNewCatView($cat){
		$allinfo = $this->selectCategory($cat);
		$count = $allinfo['cat_view'];
		$newcount = $count+1;
		$updt = "cat_view = '$newcount'";
		$this->update("category", $updt , "cat_id", $cat);
	}

}