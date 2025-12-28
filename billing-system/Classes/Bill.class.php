<?php

class Bill extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** slect Bill *****************************************************
    *****************************************************************************************************************************/
	public function selectBills($condition = null){
        $bills = $this->select('*', 'bill', 'fetchAll', $condition);
        return $bills;
	}

	public function selectBill($condition){
        $bill = $this->select('*', 'bill', 'fetch', $condition);
        return $bill;
	}

    public function countBills($condition = null){
        $bills = $this->select('*', 'bill', 'rowCount', $condition);
        return $bills;
    }

    public function billId(){
        $id = $this->lastId();
        return $id;
    }

    /*****************************************************************************************************************************
    **************************************************** create Bill ******************************************************
    *****************************************************************************************************************************/
    protected $client, $car, $price;

    private function setBillInfo($client, $car, $price) {
        $this->client         = filter_var($client, FILTER_SANITIZE_NUMBER_INT);
        $this->car            = filter_var($car, FILTER_SANITIZE_NUMBER_INT);
        $this->price          = filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    }

    /* Insert New Admin */
    private function insertBill(){
        $value = "'$this->client', '$this->car', '$this->price', now()";
        $colum = '`client_id`, `car_id`, `price`, `date`';
        $respons = $this->insert('bill' , $colum , $value);
        if($respons == TRUE){
            $result['status'] = 0;
            $result['msg'] = 'Facture a ete ajouter avec success';
        }else{
            $result['status'] = 1;
            $result['msg'] = 'dsl l\'opération a été échoué ressayer plus tard';
        }
        return $result;
    }

    public function addNewBill($client, $car, $price){
        $this->setBillInfo($client, $car, $price);
        $result = $this->insertBill();
        return $result;
    }
} 

?>