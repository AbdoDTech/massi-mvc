//Creat A New Request
//1. XMLHttpRequest

var myRequest;

if(window.XMLHttpRequest) {

	myRequest = new XMLHttpRequest();

}else {

	myRequest = new ActiveXObject("Microsoft.XMLHTTP");

}

// Send A New Request (POST)

myRequest.open("POST", "info.php", false);

myRequest.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

myRequest.send("name=massi&nakma=sahi");

// Send A New Request (GET)

myRequest.open("GET", "info.php", false);

myRequest.send();

// Storeg The Resulte when is false

var myDiv = document.getElementById('myInfo');

myDiv.innerHTML = myRequest.responseText ;



// Storeg The Resulte when is true

myRequest.onreadystatechange = function() {

var myDiv = document.getElementById('myInfo');

myDiv.innerHTML = myRequest.responseText ;

}

myRequest.open("GET", "info.php", true);

myRequest.send();