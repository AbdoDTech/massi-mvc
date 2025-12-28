<?php

class Diagnostic extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** slect Diagnostic *****************************************************
    *****************************************************************************************************************************/
	public function selectDiagnostics($condition = null){
        $diagnostics = $this->select('*', 'diagnostic', 'fetchAll', $condition);
        return $diagnostics;
	}

	public function selectDiagnostic($condition){
        $diagnostic = $this->select('*', 'diagnostic', 'fetch', $condition);
        return $diagnostic;
	}

    public function countDiagnostics($condition = null){
        $diagnostics = $this->select('*', 'diagnostic', 'rowCount', $condition);
        return $diagnostics;
    }

    /*****************************************************************************************************************************
    **************************************************** create Diagnostic ******************************************************
    *****************************************************************************************************************************/
    protected $title, $price, $quantitie, $total, $car, $bill;

    private function setDiagnosticInfo($title, $price, $quantitie, $total, $car, $bill) {
        $this->title          = filter_var($title, FILTER_SANITIZE_STRING);
        $this->price          = filter_var($price, FILTER_SANITIZE_NUMBER_INT);
        $this->quantitie      = filter_var($quantitie, FILTER_SANITIZE_NUMBER_INT);
        $this->total          = filter_var($total, FILTER_SANITIZE_NUMBER_INT);
        $this->car            = filter_var($car, FILTER_SANITIZE_STRING);
        $this->bill           = filter_var($bill, FILTER_SANITIZE_NUMBER_INT);
    }

    /* Insert New Admin */
    private function insertDiagnostic(){
        $value = "'$this->title', '$this->price', '$this->quantitie', '$this->total', '$this->car', '$this->bill'";
        $colum = '`title`, `price`, `unites`, `total_price`, `car_id`, `bill_id`';
        $respons = $this->insert('diagnostic' , $colum , $value);
        if($respons == TRUE){
            $result['status'] = 0;
            $result['msg'] = 'Diagnostique a ete ajouter avec success';
        }else{
            $result['status'] = 1;
            $result['msg'] = 'dsl l\'opération a été échoué ressayer plus tard';
        }
        return $result;
    }

    public function addNewDiagnostic($title, $price, $quantitie, $total, $car, $bill){
        $this->setDiagnosticInfo($title, $price, $quantitie, $total, $car, $bill);
        $result = $this->insertDiagnostic();
        return $result;
    }
} 

?>