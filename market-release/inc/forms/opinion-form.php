<?php
if(isset($_SESSION['user'])){
    $name = $_SESSION['user']['first_name'];
    $email = $_SESSION['user']['email'];
}else{
    $name = '';
    $email = '';
}
?>
<form class="rev-form br br-rd" id="client-review">
    <div class="input-area-two">
        <div class="input-area">
            <label>Nom</label>
        <input type="hidden" name="review" value="im-review">
            <input type="text" name="nom" required="required" value="<?php echo $name;?>">
        </div>                
        <div class="input-area">
            <label>Votre Email</label>
            <input type="email" name="email" required="required" value="<?php echo $email;?>">
        </div>
    </div>
    <div class="input-area">
        <label>Titre</label>
        <input type="text" name="title">
    </div>
    <div class="input-area">
        <label>Votre Message SVP</label>
        <textarea name="message"></textarea>
    </div>
    <div class="sending-btn"><input type="submit" id="submit" value="Envoyer" class="btn btn--orange message-btn"></div>
</form>