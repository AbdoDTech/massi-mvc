//Creat A New Request
//1. XMLHttpRequest

var myRequest;

if(window.XMLHttpRequest) {

	myRequest = new XMLHttpRequest();

}else {

	myRequest = new ActiveXObject("Microsoft.XMLHTTP");

}

function run() {

	// Storeg The Resulte when is true

	myRequest.onreadystatechange = function() {

		var myDiv = document.getElementById('myInfo');

		if(this.readyState == 4 && this.status == 200) {

			myDiv.innerHTML = "<p>Hi</p><br/>" ;
			myDiv.innerHTML += myRequest.responseText ;

		}else if(this.readyState < 4 && this.readyState > 0){

			myDiv.innerHTML = "<img src='img/spinner.gif'>please wait .... <br/>";

		}else {

			myDiv.innerHTML = "<h1>your no request</h1>";

		}


	}

	myRequest.open("GET", "info.php", true);

	myRequest.send();

}