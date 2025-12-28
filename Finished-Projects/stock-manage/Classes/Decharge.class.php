 <?php
class Decharge extends MysqliConnect {
	protected $n_marque, $tquant, $date, $marqunam, $n_model, $modelnam, $mquant, $mprice, $user, $source, $paid, $rest;
    
    public function setInput($n_marque, $tquant, $date, $marqunam, $n_model, $modelnam, $mquant, $mprice, $user, $source, $paid, $rest){
        $this->n_marque = $n_marque; 
        $this->tquant 	= $tquant; 
        $this->date 	= $date; 
        $this->marqunam = $marqunam; 
        $this->n_model 	= $n_model; 
        $this->modelnam = $modelnam; 
        $this->mquant 	= $mquant; 
        $this->mprice 	= $mprice;
        $this->user 	= $user;
        $this->source 	= $source;
        $this->paid     = $paid;
        $this->rest     = $rest;
    }

    private function insertDecharge(){
    	$value = "'$this->source', '$this->tquant', '$this->user', '$this->date', '$this->paid', '$this->rest'";
    	$this->insert('decharge','`source`, `quantity`, `user_add`, `date`, `paid`, `rest`', $value);
    	if($this->execute()){
    		return 1;
    	}
    }

    public function getAllDech($other = null){
        $this->query('*', 'decharge' , $other);
        if($this->execute() and $this->rowCount() > 0){
            while ($dech = $this->fetch()){
                $dechs[] = $dech;
            }
            return $dechs;
        }
        return NULL;
    }

    private function checkBrand(){
    	$i = 0;

    	while ($i < $this->n_marque) {
    		$brand_nam = $this->marqunam[$i];
    		$this->query('brand_id', 'brands', "WHERE brand_name = '{$brand_nam}'");
    		$this->execute();
    		if($this->rowCount() > 0){
    			$br_id = $this->fetch();
    			$br = $br_id['brand_id'];
    			$x = 0;    			    			
    			$y += 0;    						
    			while ($x < $this->n_model[$i]) {
    				$prod_name = $this->modelnam[$y];
    				$this->query('product_id, quantity', 'product', "WHERE product_name = '{$prod_name}'");
    				$this->execute();
    				if($this->rowCount() > 0){
    					$res = $this->fetch();
    					$newq = $res['quantity'] + $this->mquant[$y];
    					$nprice = $this->mprice[$y];
    					$data = "price = '{$nprice}', quantity = '{$newq}'";
    					$this->update('product', $data, 'product_id', $res['product_id']);
    					$this->execute();
    				}else{
    					$names = $this->modelnam[$y];
    					$prix = $this->mprice[$y];
    					$quantitie = $this->mquant[$y];
    					$values = "'{$names}', '{$prix}', '{$br}', '{$quantitie}'";
    					$this->insert('product','`product_name`, `price`, `brand_id`, `quantity`', $values);
    					$this->execute();
    				}
    				$x++;
    				$y++;
    			}
    		}else{
    			$mname = $this->marqunam[$i];
    			$cmodel = $this->n_model[$i];
    			$value = "'$mname', '$cmodel', '$this->user', '$this->date', '$this->paid', '$this->rest'";
    			$this->insert('brands','`brand_name`, `brand_product`, `user_add`, `add_date`, `paid`, `rest`', $value);
    			if($this->execute()){
    				$this->query('brand_id', 'brands', "WHERE brand_name = '{$mname}'");
    				$this->execute();
    				$br_id = $this->fetch();
    				$br = $br_id['brand_id'];
    				$x = 0;    				    			
	    			$y += 0;
	    			  			
	    			while ($x < $this->n_model[$i]) {
	    				$namees = $this->modelnam[$y];
	    				$prixe = $this->mprice[$y];
	    				$quanta = $this->mquant[$y]; 					
						$values = "'{$namees}', '{$prixe}', '{$br}', '{$quanta}'";
						$this->insert('product','`product_name`, `price`, `brand_id`, `quantity`', $values);
						$this->execute();					
						$x++;
						$y++;
	    			}
    			}
    		}
    		$i++;
    	}
    }

    public function displayError(){
    	if($this->insertDecharge() == 1){
    		$this->checkBrand();
    	}else{
    		return 1;
    	}
    	
    }

}