<form class="message-respons new-one" id="send-msg">
	<div class="input-area rcvr rcv-1">
		<label>Email</label>
		<input type="email" name="send-to" placeholder="Tapez l'adress email du destinataire" autofocus required>
	</div>
	<div class="input-area rcvr rcv-2">
		<label>Sujets</label>
		<input type="text" name="subject" placeholder="Tapez le sujets du Message" required>
	</div>
	<div class="input-area mesago">
		<label>Message</label>
		<textarea placeholder="Votre Message Ici..." name="message" required></textarea>
	</div>
	<input type="submit" name="submit" class="btn btn--blue new-add" value="Envoyer">
	<div id="form-result"></div>
</form>