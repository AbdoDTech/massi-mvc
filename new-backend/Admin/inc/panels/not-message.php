<?php
/* select messages to show */
$condition = " ORDER BY recieve_date DESC LIMIT 15";
$my_new_messages = $messages->selectMessages($condition, 30);
/* update message seen */
$messages->makeMessagesAsReas($my_new_messages);
foreach($my_new_messages as $msg){ 
	$type = $msg['type'] == 'review' ? 'comment' : 'envelope'; ?>
	<a href="?content=messages"><li class="drop-down-child">
		<span class="name"><i class="fa fa-<?php echo $type;?> fa-md colored"></i><?php echo $msg['name'];?></span>
		<span class="date"><?php echo $msg['date'];?></span>
		<span class="msg"><?php echo $msg['content'];?></span>
	</li></a>
<?php } ?>
<a href="?content=messages" class="see-all">Voir Tout Les Message >></a>