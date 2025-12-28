<?php

if(isset($_POST['query']) && is_string($_POST['query'])){
/* reorder messages */
	include_once '../App/init.php';
	/* prepar query */
	$query = $_POST['query'];
	if($query == 'new'){
		$condition = "WHERE status = 'new'";
	}elseif($query == 'follow'){
		$condition = "WHERE follow = 1";
	}elseif($query == 'message'){
		$condition = "WHERE type = 'message'";
	}elseif($query == 'review'){
		$condition = "WHERE type = 'review'";
	}else{
		$condition = "";
	}
	$other = $condition;
	/* creat query */
	$limit = PERPAGE;
	$condition .= " ORDER BY recieve_date DESC LIMIT ".$limit;
	$AllMessages = $messages->selectMessages($condition);
	/* count pages for paggintaion */
	$all_of_ele = $messages->selectMessages($other);
	$pages = ceil(sizeof($all_of_ele) / $limit);
	include ('../inc/tabels/messages-tabel.php');
	die();

}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    $page = $_POST['pagginat'];
    $filter = $_POST['title'];
    if($filter == 'new'){
		$condition = " WHERE status = 'new'";
	}elseif($filter == 'follow'){
		$condition = " WHERE follow = 1";
	}elseif($filter == 'message'){
		$condition = " WHERE type = 'message'";
	}elseif($filter == 'review'){
		$condition = " WHERE type = 'review'";
	}else{
		$condition = "";
	}
	$other = $condition;
    $limit = PERPAGE;
    $offset = ($page - 1) * $limit;
    $condition .= ' ORDER BY recieve_date DESC LIMIT '.$offset.', '.$limit;
    $AllMessages = $messages->selectMessages($condition);
	/* count pages for paggintaion */
	$all_of_ele = $messages->selectMessages($other);
	$pages = ceil(sizeof($all_of_ele) / $limit);
    include_once '../inc/tabels/messages-tabel.php';
    die();

}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete admin */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('messages', 'message_id', $id, $img);
    if($result == TRUE){
        echo '<div class="scc-msg">
                <span class="close">OK L\'élément a ete suprimer</span>
                <span></span>
              </div>';
    }else{
        echo '<div class="err-msg">
                <span class="close">Dsl l\'opération a ete échoué, réessayer plus tard</span>
                <span></span>
              </div>';
    }
    die();

}elseif(isset($_POST['id']) && is_numeric($_POST['id'])){
/* show message */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$message = $messages->selectMessage($id);
	if($message['type'] == 'message' && $message['status'] == 'new'){
		$shet = $messages->editMessage($message['msg_id'], 'done');
	}
	include_once '../inc/panels/show-message.php';
	die();

}elseif(isset($_POST['msg']) && isset($_POST['action'])){
/* react to message */
	include_once '../App/init.php';
	$id = $_POST['msg'];
	$action = $_POST['action'];
	$respons = $messages->editMessage($id, $action);
	echo json_encode($respons);
	die();

}elseif(isset($_POST['forum']) && $_POST['forum'] == 'new-message'){
/* show new message form */
	include_once '../inc/forms/new-message.php';
	die();

}elseif(isset($_POST['send-to'])){
/* send message */
	include_once '../App/init.php';
	$messages->setMessageInfo($_POST['send-to'], $_POST['subject'], $_POST['message']);
	$respons = $messages->sendMessage();
	die();

}else{
	echo 'try later baby';
}