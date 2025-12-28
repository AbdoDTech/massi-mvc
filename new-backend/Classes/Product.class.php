<?php

class Product extends MysqliConnect {

	/* Select All products */
	public function selectProducts($others = null){
		$result = $this->select('*','product','fetchAll',$others);
		return $result;
	}

	/* Select One product */
	public function selectProduct($id){
		$my_raquest = ' WHERE prod_id = '.$id.'';
		$result = $this->select('*','product','fetch',$my_raquest);
		return $result;
	}

	public function selctProdBySorting($condition, $query, $pages){
		$sorting = explode(' ',$condition);
		if($sorting[0] === 'prod_sell'){
			$query .= " ORDER BY ".$sorting[0]." ".$sorting[1]."";
		}elseif($sorting[0] === 'remise'){
			$query .= " ORDER BY ".$sorting[0]." ".$sorting[1]."";
		}elseif($sorting[0] === 'weight'){
			$query .= " ORDER BY ".$sorting[0]." ".$sorting[1]."";
		}elseif($sorting[0] === 'prod_desc'){
			$query .= " ORDER BY ".$sorting[0]." ".$sorting[1]."";
		}else {
			$query .= " ORDER BY prod_ord";
		}
		$query .= " LIMIT ".$pages;
		$prods = $this->selectProducts($query);
		return $prods;
	}

	public function selectForSearch($target, $limit){
		$respons = array();
		$query = " WHERE (prod_name LIKE '%$target%' OR prod_desc LIKE '%$target%') AND prod_quanti > 0 ORDER BY prod_ord DESC LIMIT ".$limit;
		$num_rows = $this->select('*','product','rowCount',$query);
		if($num_rows > 0){
			$respons['status'] = 1;
			$respons['content'] = $this->fetchAll();
		}else {
			$respons['status'] = 0;
			$respons['content'] = 'il n\'y a aucun produit avec ce nom essayez un autre nom';
		}
		return $respons;
	}

}