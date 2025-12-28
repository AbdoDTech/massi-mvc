<?php
if($message['type'] == 'review'){
	$type = $message['status'] == 'aproved' ? 'comment-o' : 'comment aprover';
}else{
	$type = 'envelope-open';
}
$follow = $message['follow'] == 1 ? 'unfollow' : 'follow';
?>
<div class="message">
	<div class="message-head">
		<span class="user"><i class="fa fa-user-circle fa-lg"></i></span><span class="email"><?php echo $message['email']; ?></span>
		<span class="icones">
			<i class="fa fa-<?php echo $type;?> fa-md" data-id="<?php echo $message['msg_id'];?>" data-action="done"></i>
			<i class="fa fa-star <?php echo $follow;?> fa-md aprover" 
				data-id="<?php echo $message['msg_id'];?>" 
				data-action="<?php echo $follow;?>">
			</i>
			<i class="fa fa-trash fa-md"></i>
		</span>
	</div>
	<div class="message-body">
		<h4 class="subject"><?php echo $message['subject'];?> :</h4>
		<p><?php echo $message['content'];?></p>
		<div>
			<span class="name">Envoyé Par: <?php echo $message['name']; ?></span>
			<span class="time">Le: <?php echo $message['recieve_date']; ?></span>
		</div>
	</div>
	<form class="message-respons" id="send-msg">
		<div class="input-area sub">
			<label>Sujets</label>
			<input type="text" name="subject" required>
			<input type="hidden" name="send-to" value="<?php echo $message['email'];?>">
		</div>
		<div class="input-area msgo">
			<label>Reponse</label>
			<textarea placeholder="Votre Message Ici....." name="message" required></textarea>
		</div>
		<input type="submit" name="submit" class="btn btn--blue new-add" value="Reponder">
		<div id="form-result"></div>
	</form>
</div>