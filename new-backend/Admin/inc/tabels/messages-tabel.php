<?php foreach($AllMessages as $msg){ 
	if($msg['type'] == 'review'){
		$type = $msg['status'] == 'aproved' ? 'comment-o' : 'comment actioni';
	}else{
		$type = $msg['status'] == 'aproved' ? 'envelope-open' : 'envelope actioni';
	}
	$follow = $msg['follow'] == 1 ? 'unfollow' : 'follow';
	$status = $msg['status'] == 'aproved' ? 'done' : '';
	?>
<li class="msg <?php echo $status;?>">
	<div class="msg-info see-info" data-name="messages" data-id="<?php echo $msg['id'];?>">
		<span><?php echo $msg['email'];?></span><span class="date"><?php echo $msg['date'];?></span>
		<span class="subject"><?php echo $msg['subject'];?></span><p><?php echo $msg['content'];?></p>
	</div>
	<div class="msg-action">
		<i class="fa fa-star fa-lg <?php echo $follow;?> actioni" data-id="<?php echo $msg['id'];?>" data-action="<?php echo $follow;?>"></i>
		<i class="fa fa-<?php echo $type;?> fa-lg" 
			data-id="<?php echo $msg['id'];?>" 
			data-action="done" 
			data-type="<?php echo $msg['type'];?>">
		</i>
		<i class="fa fa-trash fa-lg deleteme" data-id="<?php echo $msg['id'];?>" data-name="messages"></i>
		<input type="hidden" class="myimg" value="none">
	</div>
</li>
<?php } ?>
<div class="paggination">
    <span class="dst-page dst-prev"><i class="fa fa-arrow-left"></i></span>
    <p class="number-pages">
        <span class="dst-page current" data-page="1">1</span>
        <?php 
        for ($i=2; $i <= $pages; $i++) {
           echo '<span class="dst-page" data-page="'.$i.'">'.$i.'</span>';
        } ?>
    </p>
    <span class="dst-page dst-next" data-max="<?php echo $pages;?>"><i class="fa fa-arrow-right"></i></span>
    <input type="hidden" id="hidden-query" value="all" data-order="DESC" data-table="messages">
</div>