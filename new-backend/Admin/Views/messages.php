<?php /* count table pages */
if($_SESSION['admin']['position'] === 'boss'){
$limit = PERPAGE;
$all_of_ele = $messages->selectMessages();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get products */
$order = 'DESC';
$condition = ' ORDER BY recieve_date '.$order.' LIMIT '.$limit;
$AllMessages = $messages->selectMessages($condition);
$i = 1;
?>
<!-- Interactive POP-UP shows product info -->
<div class="pop-up">
    <div class="in-pop">
        <i class="fa fa-close fa-lg colored close"></i>
        <div id="resault"></div>
    </div>
</div>
<div class="messagrie dark-shad">
	<div class="messagrie-head">
		<span class="msg-fltr active" data-query="all"><i class="fa fa-inbox fa-md"></i>Tous Les Messages </span>
		<span class="msg-fltr" data-query="new"><i class="fa fa-envelope fa-md"></i>Nouveau Messages</span>
		<span class="msg-fltr" data-query="follow"><i class="fa fa-star fa-md"></i> Messages Suivi</span>
		<span class="msg-fltr" data-query="message"><i class="fa fa-envelope-open fa-md"></i>Messages</span>
		<span class="msg-fltr" data-query="review"><i class="fa fa-comment fa-md"></i>Commentaires</span>
	</div>
	<ul class="messagrie-body pag-tab">
		<?php include_once 'inc/tabels/messages-tabel.php'; ?>
	</ul>
</div>
<span class="new-message" id="new-message"><i class="fa fa-plus fa-lg"></i></span>
<?php }else{
    header('location: index.php');
} ?>