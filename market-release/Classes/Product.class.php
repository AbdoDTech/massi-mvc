<?php

class Product extends MysqliConnect {

	/* Select All products */
	public function selectProducts($others = null){
		$this->query('*','product',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One product */
	public function selectProduct($id){
		$my_raquest = ' WHERE prod_id = '.$id.'';
		$this->query('*','product',$my_raquest);
		$this->execute();
		$result = $this->fetch();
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
		$this->query('*','product',$query);
		if($this->execute()){
			$num_rows = $this->rowCount();
			if($num_rows > 0){
				$respons['status'] = 1;
				$respons['content'] = $this->fetchAll();
			}else {
				$respons['status'] = 0;
				$respons['content'] = 'il n\'y a aucun produit avec ce nom essayez un autre nom';
			}
		}else {
			$respons['status'] = 0;
			$respons['content'] = 'le système ne pouvait pas fonctionner correctement, essayez à nouveau';
		}
		return $respons;
	}

}