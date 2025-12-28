<?php
$cond = " WHERE delivry_guy = " . $_SESSION['admin']['id'] . " AND status = 'livré' LIMIT 5";
$orderDetail = $orders->selectOrders($cond);

$condition = " WHERE delivry_guy = ".$_SESSION['admin']['id']." AND status = 'Envoyé'";
$neworder = $orders->selectOrders($condition);
?>

<!-- Interactive POP-UP show user info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<nav class="nav-bar darker-shad">
	<div class="logo-box">
		<span><i class="fa fa-bars fa-fw" id="tgl-btn"></i></span>
		<span></span>
	</div>
	<div class="user-box">
		<a href="index.php?logout=yes"><span><i class="fa fa-sign-out fa-fw"></i></span></a>
	</div>
</nav>

<div class="wrapper-d">
	<div class="delivry">
		<form method="POST" id="slc-ord" class="delivry-form">
			<div class="input-area dlv-agt-inp">
				<label>Numero De Command</label>
				<input type="number" name="cmd-dlv" class="dark-shad" id="description" autofocus="autofocus">
			</div>
			<input type="submit" name="submit" value="Detaile" class="btn btn--blue btn--block dlv-agt-btn">
		</form>
	</div>

	<ul class="delivry selectioned" id="ord-send">
		<h3 class="dark-shad">Command Selectioner</h3>
		<?php
		if(is_array($neworder)){
			foreach ($neworder as $new) {
				$clientInf = $client->selectClient($new['client_id']);
				echo '<li class="ord show-map" data-ording="'.$new['order_id'].'" id="rem-'.$new['order_id'].'">
						<p>
							<span class="name">'.$clientInf['fname'].'</span> 
							<span class="number">0 '.$clientInf['phone_num'].'</span>
							<span class="fa fa-eye fa-lg colored icon"></span>
						</p>
						<p class="adress">'.$clientInf['adress'].'</p>
					  </li>';
			}
		}else{
			echo 'il n\'y a pas d\'command pour montrer';
		} ?>
	</ul>

	<ul class="delivry">
		<h3 class="dark-shad">Command Livrer Par Vous</h3>
		<?php
		if(is_array($orderDetail)){
			foreach ($orderDetail as $detail) {
				$clientInf = $client->selectClient($detail['client_id']);
				echo '<li class="ord" data-id="'.$clientInf['user_id'].'">
						<p>
							<span class="name">'.$clientInf['fname'].'</span> 
							<span class="number">'.$detail['delivred_date'].'</span>
							<span class="fa fa-eye fa-lg colored icon"></span>
						</p>
					  </li>';
			}
		}else{
			echo 'il n\'y a pas d\'command pour montrer';
		} ?>
	</ul>
</div>