<?php
/* include html header and init file */
include_once '../../App/init.php';
$global = $_SESSION['invoice']['global'];
$detail = $_SESSION['invoice']['detail'];
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
<style type="text/css">
	body {
		width: 400px
	}

	.invoice {
		width: 400px;
	    border: 2px solid #eee;
	    padding: 0 2.5% 2%;
	}

	.invoice .header {text-align: center;margin-bottom: 20px;}
	.invoice .header h2 {margin-bottom: 5px}
	.invoice .header img{width: 100px;border-bottom: 1px solid #aaa;padding: 3px 9px;}

	.invoice .glb-inf-inv {list-style-type: none;margin: 0 0 25px;padding: 0;font-size: 17px}
	li span{width: 50%;display: inline-block}
	li span:first-of-type{text-align: left}
	li span:last-of-type{text-align: right}

	.invoice table {width: 100%;font-size: 13px;color: #615c5c;}
	table tr {text-align: left}
	table tr th,.invoice table tr td {border: unset;border-bottom: 1px solid #969696;padding: 4px;}

	.invoice .total-price{display :flex; justify-content: flex-end;width: 100%;}
	.total-price span{width: 17%;display: block;font-size: 15px;text-align: left}

</style>
</head>
<body>
	<div class="invoice">
		<div class="header"><h2>Market-City </h2><img src="../../uplaod/layout/layout5e9462a3376e1.svg"></div>
		<ul class="glb-inf-inv">
			<li><span>Numero De Vent: </span><span><?php echo $global['number']; ?></span></li>
			<li><span>Le nom du vendeur: </span><span><?php echo $global['admin']; ?></span></li>
			<li><span>la date d'achat: </span><span><?php echo $global['time']; ?></span></li>
			<li><span>Site Web: </span><span> ailan-web.com</span></li>
			<li><span>Telephone1: </span><span> 0540219236</span></li>
			<li><span>Telephone2: </span><span> 0772884256</span></li>
		</ul>
		<table class="">
			<thead>
				<tr>
					<th>Nom </th>
					<th>qnt </th>
					<th>p.d'Unité </th>
					<th>p.total </th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($detail as $prod){ ?>
					<tr>
						<td><?php echo $prod['name'];?></td>
						<td><?php echo $prod['qnt'];?></td>
						<td><?php echo $prod['unit'];?>.00DA</td>
						<td><?php echo $prod['price'];?>.00DA</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
		<div class="total-price"><span><?php echo $global['price']; ?>.00DA</span></div>
		<?php unset($_SESSION["invoice"]);?>
	</div>
</body>
<script type="text/javascript">
	window.print();
    setTimeout(function(){ window.close() }, 6000);
</script>
</html>
