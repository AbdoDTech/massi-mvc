<?php
class Command extends MysqliConnect{	
	protected $name , $num , $pie , $date , $models , $tot_piece , $tot_prix, $products, $quants, $paid, $reste, $user_id;
    
    public function setInput($name , $num , $pie , $date , $models , $tot_piece , $tot_prix, $products, $quants, $paid, $reste, $user_id){
        $this->name      = $this->html($name);
        $this->num       = (int)$num;
        $this->pie       = (int)$pie;
        $this->date      = $date;
        $this->models    = (int)$models;
        $this->tot_piece = (int)$tot_piece;
        $this->tot_prix  = (int)$tot_prix;
        $this->products  = $products;
        $this->quants    = $quants;
        $this->paid      = (int)$paid;
        $this->reste      = (int)$reste;
        $this->user_id   = (int)$user_id;
    }

    public function special(){
        $i = 0;
        while ($i < $this->models) {
            $newq = $this->selectProduct($this->products[$i]) - $this->quants[$i];
            $this->updateProduct($newq, $this->products[$i]);
            $i++;
        }
        
    }

    public function getAllOrder($other = null){
        $this->query('*', 'orders' , $other);
        if($this->execute() and $this->rowCount() > 0){
            while ($order = $this->fetch()){
                $orders[] = $order;
            }
            return $orders;
        }
        return NULL;
    }

    private function selectProduct($id){
        $this->query('quantity', 'product', "WHERE product_id = '{$id}'");
        $this->execute();
        $p_quant = $this->fetch();
        return $p_quant['quantity'];
    }

    private function updateProduct($newq, $product){
        $data = "quantity = '{$newq}'";
        $this->update('product' , $data , 'product_id', $product);
        $this->execute();
    }

    public function displayError(){
    	if($this->checkInput() == 1){
    		if($this->insertOrder() == 1){
                $this->special();
    			return 1;
    		}else{
    			return 0;
    		}
    	}else{
    		return 0;
    	}
    }

    public function checkInput(){
    	if(empty($this->name)){
    		return 0;
    	}elseif(empty($this->num)){
    		return 0;
    	}elseif(empty($this->pie)){
    		return 0;
    	}elseif(empty($this->date)){
    		return 0;
    	}elseif(empty($this->models)){
    		return 0;
    	}elseif(empty($this->tot_piece)){
    		return 0;
    	}elseif(empty($this->tot_prix)){
    		return 0;
    	}else{
    		return 1;
    	}
    }

    private function insertOrder(){
    	$this->insert('orders', 'order_date, client_name, client_contact, grand_total, paid, reste, payment_type, user_id', "'$this->date', '$this->name' , '$this->num', '$this->tot_prix', '$this->paid', '$this->reste','$this->pie', '$this->user_id'");
    	if($this->execute()){
    		return 1;
    	}else{
    		return 0;
    	}
    }

    public function countOrders(){
        $this->query('order_id', 'orders');
        $this->execute();
        if($this->rowCount() > 0){
            return $this->rowCount();
        }else{
            return 0;
        }
    }
}