<?php

class Client extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** slect client *****************************************************
    *****************************************************************************************************************************/
	public function selectClients($condition = null){
        $clients = $this->select('*', 'client', 'fetchAll', $condition);
        return $clients;
	}

	public function selectClient($condition){
        $client = $this->select('*', 'client', 'fetch', $condition);
        return $client;
	}

    public function countClients($condition = null){
        $clients = $this->select('*', 'client', 'rowCount', $condition);
        return $clients;
    }

    public function clientId(){
        $id = $this->lastId();
        return $id;
    }
    /*****************************************************************************************************************************
    **************************************************** create client ******************************************************
    *****************************************************************************************************************************/
    protected $name, $phone, $adress;

    private function setClientInfo($name, $phone, $adress = null) {
        $this->name     = filter_var($name, FILTER_SANITIZE_STRING);
        $this->phone    = filter_var($phone, FILTER_SANITIZE_NUMBER_INT);
        $this->adress   = filter_var($adress, FILTER_SANITIZE_STRING);
    }

    /* Insert New client */
    private function insertClient(){
        $value = "'$this->name', '$this->phone', '$this->adress'";
        $colum = '`name`, `phone`, `adress`';
        $respons = $this->insert('client' , $colum , $value);
        if($respons == TRUE){
            $result['status'] = 0;
            $result['msg'] = 'Client a ete ajouter avec success';
        }else{
            $result['status'] = 1;
            $result['msg'] = 'dsl l\'opération a été échoué ressayer plus tard';
        }
        return $result;
    }

    public function addNewClient($name, $phone, $adress = null){
        $this->setClientInfo($name, $phone, $adress);
        $result = $this->insertClient();
        return $result;
    }
} 

?>