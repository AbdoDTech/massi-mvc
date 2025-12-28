<?php
/* count new messages */
$condition = " WHERE seen = 0";
$count_new_msg = $messages->selectMessages($condition);
$count = sizeof($count_new_msg);
?>
<nav class="nav-bar darker-shad">

	<div class="logo-box">
		<span><i class="fa fa-bars fa-fw" id="tgl-btn"></i></span>
		<span></span>
	</div>

	<div class="user-box">
		<span class="my-icon" data-type="message">
			<span class="my-not" data-count="<?php echo $count;?>"><?php echo $count;?></span>
			<i class="fa fa-envelope fa-fw"></i><i class="fa fa-caret-down fa-fw"></i>
		</span>
		<ul class="drop-down message-drop darker-shad">
			
		</ul>
		<a href="index.php?content=setting"><span class="my-icon"><i class="fa fa-user fa-fw"></i></span></a>
		<a href="index.php?logout=yes"><span class="my-icon"><i class="fa fa-sign-out fa-fw"></i></span></a>
	</div>	

</nav>