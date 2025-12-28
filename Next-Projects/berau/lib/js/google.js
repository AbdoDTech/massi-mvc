function initMap(){
	var location = {lat: 36.187262, lng: 5.402931};
	var map = new google.maps.Map(document.getElementById("map"), {
		zoom: 4,
		center: location,
	});
}