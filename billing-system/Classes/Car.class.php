<?php

class Car extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** slect car *****************************************************
    *****************************************************************************************************************************/
	public function selectCars($condition = null){
        $cars = $this->select('*', 'car', 'fetchAll', $condition);
        return $cars;
	}

	public function selectCar($condition){
        $car = $this->select('*', 'car', 'fetch', $condition);
        return $car;
	}

    public function countCars($condition = null){
        $cars = $this->select('*', 'car', 'rowCount', $condition);
        return $cars;
    }

    public function carId(){
        $id = $this->lastId();
        return $id;
    }

    /*****************************************************************************************************************************
    **************************************************** create car ******************************************************
    *****************************************************************************************************************************/
    protected $name, $regestration, $distance, $client;

    private function setCarInfo($name, $regestration, $distance, $client) {
        $this->name         = filter_var($name, FILTER_SANITIZE_STRING);
        $this->regestration = filter_var($regestration, FILTER_SANITIZE_STRING);
        $this->distance     = filter_var($distance, FILTER_SANITIZE_NUMBER_INT);
        $this->client       = filter_var($client, FILTER_SANITIZE_NUMBER_INT);
    }

    /* Insert New Admin */
    private function insertCar(){
        $value = "'$this->name', '$this->regestration', '$this->distance', '$this->client'";
        $colum = '`name`, `regestration`, `distance`, `client_id`';
        $respons = $this->insert('car' , $colum , $value);
        if($respons == TRUE){
            $result['status'] = 0;
            $result['msg'] = 'Véhicule a ete ajouter avec success';
        }else{
            $result['status'] = 1;
            $result['msg'] = 'dsl l\'opération a été échoué ressayer plus tard';
        }
        return $result;
    }

    public function addNewCar($name, $regestration, $distance, $client){
        $this->setCarInfo($name, $regestration, $distance, $client);
        $result = $this->insertCar();
        return $result;
    }
} 

?>