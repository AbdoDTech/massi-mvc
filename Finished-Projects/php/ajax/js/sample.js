function globalreq() {
	var myRequest;
	if(window.XMLHttpRequest) {
		myRequest = new XMLHttpRequest();
	}else {
		myRequest = new ActiveXObject("Microsoft.XMLHTTP");
	}

	return myRequest;
}

// Auto Select

function memberInfo() {
	var myRequest = globalreq();
	myRequest.onreadystatechange = myData;
	myRequest.open("GET", "select.php", true);
	myRequest.send();
}

function myData() {

	var infoTable = document.getElementById('updatme');

	if(this.readyState == 4 && this.status == 200) {
		infoTable.innerHTML = this.responseText; 
	}else if(this.readyState > 0 && this.readyState < 4 ) {
		infoTable.innerHTML = "<img src'img/spinner.gif'>";
	}else {
		infoTable.innerHTML = "Error";
	}
}

memberInfo();

// Auto Insert

function insertMembinf(){
	
	var myRequest = globalreq();
	var userinf = document.getElementById('user').value;
	var passinf = document.getElementById('pass').value;
	var emailinf = document.getElementById('email').value;

	myRequest.onreadystatechange = function myDate() {
		var infoTable = document.getElementById('updatme');
		if(this.readyState == 4 && this.status == 200) {
			document.getElementById('user').value = "";
			document.getElementById('pass').value = "";
			document.getElementById('email').value = "";
			infoTable.innerHTML = this.responseText; 
		}else if(this.readyState > 0 && this.readyState < 4 ) {
			infoTable.innerHTML = "<img src'img/spinner.gif'>";
		}else {
			infoTable.innerHTML = "Error";
		}
	};

	myRequest.open("POST", "insert.php", true);
	myRequest.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	myRequest.send("user="+ userinf+
					"&pass="+ passinf+
					"&email="+ emailinf);

	return false;
}

// auto Delete

function deleteMember(userid){
	
	var myRequest = globalreq();

	if(confirm("Are You Sure ?")){

	myRequest.onreadystatechange = function myDater() {
		var infoTable = document.getElementById('updatme');
		if(this.readyState == 4 && this.status == 200) {
			infoTable.innerHTML = this.responseText; 
		}else if(this.readyState > 0 && this.readyState < 4 ) {
			infoTable.innerHTML = "<img src'img/spinner.gif'>";
		}else {
			infoTable.innerHTML = "Error";
		}
	};

	myRequest.open("GET", "delete.php?id="+ userid, true);
	myRequest.send("");

	}
	return false;
}