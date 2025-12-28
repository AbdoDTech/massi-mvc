<?php

session_start();

if (isset($_SESSION['user'])) {

	include 'init.php';

	$do = isset($_GET['do']) ? $_GET['do'] : 'manage';

	if($do == 'manage') { ?>

		<div class="container">
			<div class="btn-group restaurant" role="group" aria-label="...">
			  <button type="button" class="btn btn-default">Menu</button>
			  <button type="button" class="btn btn-default">Tabels</button>
			  <button type="button" class="btn btn-default">Comments</button>
			</div>
			<div class="resto-info">
				<div class="row">
					<div class="col-md-8">
						<div class="rest-room">
							<div class="row">
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
							</div>
							<div class="row">
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
							</div>
							<div class="row">
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
								<div class="col-md-3"><div class="tabla"> test</div></div>
							</div>
						</div>
					</div>
					<div class="col-md-4">
						comment
					</div>
				</div>
			</div>
		</div>
	<?php }


} else {

	header('location: index.php');

}

include $tem . 'footer.php';