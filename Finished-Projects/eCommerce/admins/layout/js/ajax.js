 function globalreq() {
	var myRequest;
	if(window.XMLHttpRequest) {
		myRequest = new XMLHttpRequest();
	}else {
		myRequest = new ActiveXObject("Microsoft.XMLHTTP");
	}

	return myRequest;
}

function dleteThis(thingId, table) {
	var myRequest = globalreq();

	myRequest.onreadystatechange = function myDate() {
		var infoTable = document.getElementById('thisisme');
		if(this.readyState == 4 && this.status == 200) {
			infoTable.innerHTML = ''; 
		}else if(this.readyState > 0 && this.readyState < 4 ) {
			infoTable.innerHTML = "<img src'img/spinner.gif'>";
		}else {
			infoTable.innerHTML = "Error";
		}
	};

	myRequest.open("GET", "delete.php?itemid="+ thingId+ "&table="+ table, true);
	myRequest.send("");
}

function activeThis(thingId) {
	var myRequest = globalreq();

	myRequest.onreadystatechange = function myData() {
		var infoTable = document.getElementById('thisisme');
		if(this.readyState == 4 && this.status == 200) {
			infoTable.innerHTML = this.responseText; 
		}else if(this.readyState > 0 && this.readyState < 4 ) {
			infoTable.innerHTML = "<img src'img/spinner.gif'>";
		}else {
			infoTable.innerHTML = "Error";
		}
	};

	myRequest.open("GET", "activate.php?itemid="+ thingId, true);
	myRequest.send("");
}