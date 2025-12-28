<?php

class Payment extends MysqliConnect {
	private $name, $email, $pass, $phone, $adress, $payType, $delivry;

	public function setPaymentInfo($name, $email, $pass, $phone, $adress, $payType, $delivry) {
		$this->name    	= filter_var($name, FILTER_SANITIZE_STRING);
		$this->email    = filter_var($email, FILTER_SANITIZE_EMAIL);
		$this->pass  	= filter_var($pass, FILTER_SANITIZE_STRING);
		$this->md5  	= md5(sha1($this->pass));
		$this->phone    = filter_var($phone, FILTER_SANITIZE_NUMBER_INT);
		$this->adress   = filter_var($adress, FILTER_SANITIZE_STRING);
		$this->payType  = filter_var($payType, FILTER_SANITIZE_STRING);
		$this->delivry  = filter_var($delivry, FILTER_SANITIZE_STRING);
	}

	public function checkPaymentInput($id){
        $check = array();
        $product = $this->checkifProdExist($id);
        if(empty($this->email) or filter_var($this->email, FILTER_VALIDATE_EMAIL) != TRUE){
            $check['msg'] = 'Veuillez Saisir Votre Email';
            $check['status'] = 0;
        }elseif(empty($this->name)){
            $check['msg'] = 'Veuillez Saisir Votre Nom SVP';
            $check['status'] = 0;
        }elseif(empty($this->pass)){
            $check['msg'] = 'Veuillez Saisir Votre Mot de passe';
            $check['status'] = 0;
        }elseif($this->phone == 0 or empty($this->phone)){
            $check['msg'] = 'Veuillez Saisir Votre Numero Telephone';
            $check['status'] = 0;
        }elseif(empty($this->adress)){
            $check['msg'] = 'Veuillez Saisir Votre Adress';
            $check['status'] = 0;
        }elseif(empty($this->payType)){
            $check['msg'] = 'Veuillez Choisie Un Type De Payment';
            $check['status'] = 0;
        }elseif(empty($this->delivry)){
            $check['msg'] = 'Veuillez Choisie Un Type De L\'ivraisone';
            $check['status'] = 0;
        }elseif(!empty($product['empty'])){
            $prd = implode(' , ', $product['empty']);
            $check['msg'] = 'Désolé, ces produits </br>('.$prd.')</br> ne sont pas disponibles, ils ont été supprimés de votre panier';
            $check['status'] = 0;
        }elseif($product['price'] < 1000){
            $check['msg'] = 'Désolé, vous ne pouvez pas commander un panier ne dépassant pas 1000.00DA';
            $check['status'] = 0;
        }else {
            $check['status'] = 1;
        }
        return $check;
    }

    /* check if product empty */
    private function checkifProdExist($id){
        $cart = $this->selecTemp($id);
        if($cart['status'] == 1){
            $details = $cart['prods'];
            $error = array();
            $price = 0;
            foreach ($details as $detail) {
                $prod = $this->selectProdQuanti($detail['detail_prod']);
                $d_qnt = $detail['detail_quanti'];
                $p_qnt = $prod['prod_quanti'];
                if($d_qnt > $p_qnt){
                    $result = $prod['prod_desc'];
                    $price += $detail['total_price'];
                    array_push($error, $result);
                    $this->delete('temp_detail', 'detail_id', $detail['detail_id']);
                    $this->execute();
                }
            }
            $respons['empty'] = $error;
            $respons['price'] = $this->updtTempPrice($cart['order']['temp_id'], $cart['order']['temp_price'], $price);
            return $respons;
        }else{
            return $cart;
        }
    }

    /* delete detail and his price */
    private function updtTempPrice($id, $dprice, $price){
        $newprice = $dprice - $price;
        $data = "temp_price = '$newprice'";
        $this->update('temp_order', $data, 'temp_id', $id);
        $this->execute();
        return $newprice;
    }

    /* select a product quantitie */
    private function selectProdQuanti($prod){
        $this->query('*', 'product', "WHERE prod_id = '$prod'");
        $this->execute();
        $prod = $this->fetch();
        return $prod;
    }

    /* check if password match */
    private function selectClientPass($id){
    	$this->query('*', "users", "WHERE `user_id` = '$id'");
    	$this->execute();
		$respons = $this->fetch();
		if($respons['user_pass'] == $this->md5){
    		$result['status'] = 1;
    		$result['user-info'] = $respons;
		}else {
			$result['status'] = 0;
    		$result['msg'] = 'Votre Mot D\'pass est incorrect' ;
		}
		return $result;
    }

    private function selecTemp($client){
    	/* select the temporarie order */
    	$this->query('*', "temp_order", "WHERE `temp_client` = '$client'");
    	$this->execute();
    	if($this->rowCount() > 0){
			$respons['order'] = $this->fetch();
			/* select the temporarie order products */
			$orderId = $respons['order']['temp_id'];
			$this->query('*', "temp_detail", "WHERE `detail_father` = '$orderId'");
	    	$this->execute();
	    	if($this->rowCount() > 0){
				$respons['status'] = 1;
				$respons['prods'] = $this->fetchAll();
			}else {
    			$respons['status'] = 0;
    			$respons['msg'] = 'Votre Panie est Vierge Selectioner Qulque Produit';
    		}
    	}else {
    		$respons['status'] = 0;
    		$respons['msg'] = 'Votre Panie est Vierge Selectioner Qulque Produit';
    	}
		return $respons;
    }

    private function preparInputs($price){
    	/* generate the code */
    	$ordcod = $this->delivry == 'Express' ? '01' : '02';
		$randnum = mt_rand(100000, 999999);
		$input['code'] = $ordcod . $randnum;
		/* count the order price with delivry */
		$del = $this->delivry == 'Standard' ? 200 : 300;
		$input['price'] = $price + $del;
		return $input;
    }

    private function createNewOrder($price, $client, $prods){
    	$inputs = $this->preparInputs($price);
    	$orderInf = "'$this->delivry', '$this->payType', now(), {$inputs['code']}, '$client', 'Nouveau', {$inputs['price']}";
        $this->insert('orders','`order_type`, `payment_type`, `order_date`, `order_code`, `client_id`, `status`, `total_price`', $orderInf);
        if($this->execute()){
        	$last_id = $this->lastId();
        	$leng = sizeof($prods);
        	for($i = 0; $i < $leng; $i++) {
        		$prod = $prods[$i];
                $quanti = $prod['detail_quanti'];
        		$detailInf = "'$quanti', {$prod['total_price']}, '$last_id', {$prod['detail_prod']}";
	        	$this->insert('order_detaile', '`prod_quant`, `price`, `order_id`, `prod_id`', $detailInf);
	        	$this->execute();
                $this->updateProdOrder($prod, $quanti);
        	}
        	$respond['status'] = 1;
        	$respond['code'] = $inputs['code'];
        }else{
        	$respond['status'] =0;
        	$respond['msg'] = 'that bitch';
        }
        return $respond;
    }

    private function removeTempOrder($id){
    	$this->delete('temp_detail', 'detail_father', $id);
    	if($this->execute()){
    		$this->delete('temp_order', 'temp_id', $id);
    		if($this->execute()){
    			$respons['status'] = 1;
    			$respons['msg'] = 'Votre Command Est envoyer';
    		}else {
    			$respons['status'] = 0;
    			$respons['msg'] = 'err de system resseyer plus tard';
    		}
    	}else {
    		$respons['status'] = 0;
    		$respons['msg'] = 'err de system resseyer plus tard';
    	}
    	return $respons;
    }

    private function setOrder($id, $oldid = null){
        $result = $this->selectClientPass($id);
        if($result['status'] == 1){
            /* catch user info to make him log in auto */
            $user = $result['user-info'];
            $newid = $oldid == null ? $id : $oldid;
            $result = $this->selecTemp($newid);
            if($result['status'] == 1){
                $tempId = $result['order']['temp_id'];
                $result = $this->createNewOrder($result['order']['temp_price'], $id, $result['prods']);
                if($result['status'] == 1){
                    $code = $result['code'];
                    $result = $this->removeTempOrder($tempId);
                    $result['msg1'] = '<div class="text-center cmd-rps"><p> merci d\'utiliser delycourse pour acheter</p>
                                       <p>Votre Code de virification 
                                        <strong style="color=green">"{'.$code.'}"</strong> svp gard ce numero pour la l\'ivraison
                                       </p>
                                       <p><a href="profil.php" class="btn btn--green">Suivie Votre Command</a></p></div>';
                    /* make user loged */
                    $_SESSION['is_logged'] = TRUE;
                    $_SESSION['user'] = [
                                'id' => $user['user_id'],
                                'email' => $user['email'],
                                'first_name' => $user['fname'],
                                'phone' => $user['phone_num'],
                                'adress' => $user['adress']
                                ];
                }
            }
        }
        return $result;
    }

    private function checkEmail(){
        $this->query('*', "users", "WHERE `email` = '$this->email'");
        $this->execute();
        if($this->rowCount() > 0){
            $respond['status'] = 1;
            $respond['user-info'] = $this->fetch();
        }else{
            $respond['status'] = 0;
        }
        return $respond;
    }

    private function checkUserCart($id){
        $this->query('*', "temp_order", "WHERE `temp_client` = '$id'");
        $this->execute();
        if($this->rowCount() > 0){
            $result['status'] = 2;
            $result['msg'] = 'you have another order';
        }else{
            $result['status'] = 1;
        }
        return $result;
    }

    private function craeteUserAccount(){
        $source_val = "'$this->email', '$this->md5', '$this->phone', '$this->name', 'Prénom', '$this->adress', now()";
        $this->insert('users','`email`, `user_pass`, `phone_num`, `fname`, `lname`, `adress`, `date_of_join`', $source_val);
        if($this->execute()){
            $respons['user-id'] = $this->lastId();
            $respons['status'] = 1;
        }else {
            $respons['status'] = 0;
            $respons['msg'] = 'err de system resseyer plus tard';
        }
        return $respons;
    }

    private function updateProdOrder($prod, $quanti){
        $id = $prod['detail_prod'];
        $condition = " WHERE prod_id = '$id'";
        $this->query('*', 'product', $condition);
        $this->execute();
        $prodct = $this->fetch();
        $newquanti = $prodct['prod_quanti'] - $quanti;
        $newCount = $prodct['prod_ord'] + $quanti;
        $data = "prod_quanti = '$newquanti', prod_ord = '$newCount'";
        $this->update("product", $data , "prod_id", $id);
        $this->execute();
    }

    public function checkClientStatus($oldid){
        /* check if all inputs is add */
    	$result = $this->checkPaymentInput($oldid);
        if($result['status'] == 1){
            /* if inputs added check if user is logged */
            if(isset($_SESSION['user']) && $_SESSION['is_logged'] == TRUE){
                /* if user is logged then set the order */
                $id = $_SESSION['user']['id'];
                $result = $this->setOrder($id);
            /* if user is not logedd */    
            }else{
                /* check if email exist  */
                $result = $this->checkEmail();
                if($result['status'] == 1){
                    /* if email exist check if password belong to this email */
                    $result = $this->selectClientPass($result['user-info']['user_id']);
                    if($result['status'] == 1){
                        /* if password matche */
                        $id = $result['user-info']['user_id'];
                        /* if user dosnt have order in account then set the order */
                        $result = $this->setOrder($id, $oldid);
                    }else {
                        /* if password dont match */
                        $result['msg'] = 'vérifier le mot de passe ou l\'e-mail';
                    }
                }else{
                    /* if email not exist create acount */
                    $result = $this->craeteUserAccount();
                    if($result['status'] == 1){
                        /* if account created set order */
                        $result = $this->setOrder($result['user-id'], $oldid);
                    }
                }
            }
        }
    	return $result;
    }
}
