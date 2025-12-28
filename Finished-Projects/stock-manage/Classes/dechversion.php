<?php

    private function checkName($i){    	
        if($this->selectBrand($i) > 0){
            $br_id = $this->fetch();
            $br = $br_id['brand_id'];
        }else{
           $this->insertBrand($i); 
        }
    }

    private function selectBrand($i){
    	$brand_nam = $this->marqunam[$i];
        $this->query('brand_id', 'brands', "WHERE brand_name = '{$brand_nam}'");
        $this->execute();
        return $this->rowCount();         
    }

    private function insertBrand($i){
    	$mname = $this->marqunam[$i];
		$cmodel = $this->n_model[$i];
		$value = "'$mname', '$cmodel', '$this->user', '$this->date'";
        $this->insert('brands','`brand_name`, `brand_product`, `user_add`, `add_date`', $value);
        if($this->execute()){
            return 1;
        }else{
            return 0;
        }

    }