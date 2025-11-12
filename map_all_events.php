<?php
include 'db_connect.php';
$query = "SELECT * FROM events";
$result = mysqli_query($conn, $query);
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Event Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #a6c0fe, #f68084);
            font-family: 'Poppins', sans-serif;
        }
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .container {
            margin-top: 50px;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-3">🎫 Live Event Map</h2>
    <p class="text-center">Explore all event venues, parking, and nearby attractions</p>
    <div id="map"></div>
    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-primary">⬅ Back to Dashboard</a>
    </div>
</div>

<script>
function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: 13.05, lng: 80.25 }
    });

    var events = <?php echo json_encode($events); ?>;

    events.forEach(function(event) {
        var marker = new google.maps.Marker({
            position: { lat: parseFloat(event.latitude), lng: parseFloat(event.longitude) },
            map: map,
            title: event.event_name
        });

        var infoWindow = new google.maps.InfoWindow({
            content: "<b>" + event.event_name + "</b><br>" + event.venue_name +
                     "<br>" + event.address +
                     "<br><a target='_blank' href='https://www.google.com/maps/dir/?api=1&destination=" + 
                     event.latitude + "," + event.longitude + "'>🗺 Get Directions</a>"
        });

        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
</script>

</body>
</html>
<?php
include 'db_connect.php';
$query = "SELECT * FROM events";
$result = mysqli_query($conn, $query);
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Event Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #a6c0fe, #f68084);
            font-family: 'Poppins', sans-serif;
        }
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .container {
            margin-top: 50px;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-3">🎫 Live Event Map</h2>
    <p class="text-center">Explore all event venues, parking, and nearby attractions</p>
    <div id="map"></div>
    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-primary">⬅ Back to Dashboard</a>
    </div>
</div>

<script>
function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: 13.05, lng: 80.25 }
    });

    var events = <?php echo json_encode($events); ?>;

    events.forEach(function(event) {
        var marker = new google.maps.Marker({
            position: { lat: parseFloat(event.latitude), lng: parseFloat(event.longitude) },
            map: map,
            title: event.event_name
        });

        var infoWindow = new google.maps.InfoWindow({
            content: "<b>" + event.event_name + "</b><br>" + event.venue_name +
                     "<br>" + event.address +
                     "<br><a target='_blank' href='https://www.google.com/maps/dir/?api=1&destination=" + 
                     event.latitude + "," + event.longitude + "'>🗺 Get Directions</a>"
        });

        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
</script>

</body>
</html>
<?php
include 'db_connect.php';
$query = "SELECT * FROM events";
$result = mysqli_query($conn, $query);
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Event Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #a6c0fe, #f68084);
            font-family: 'Poppins', sans-serif;
        }
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .container {
            margin-top: 50px;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-3">🎫 Live Event Map</h2>
    <p class="text-center">Explore all event venues, parking, and nearby attractions</p>
    <div id="map"></div>
    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-primary">⬅ Back to Dashboard</a>
    </div>
</div>

<script>
function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: 13.05, lng: 80.25 }
    });

    var events = <?php echo json_encode($events); ?>;

    events.forEach(function(event) {
        var marker = new google.maps.Marker({
            position: { lat: parseFloat(event.latitude), lng: parseFloat(event.longitude) },
            map: map,
            title: event.event_name
        });

        var infoWindow = new google.maps.InfoWindow({
            content: "<b>" + event.event_name + "</b><br>" + event.venue_name +
                     "<br>" + event.address +
                     "<br><a target='_blank' href='https://www.google.com/maps/dir/?api=1&destination=" + 
                     event.latitude + "," + event.longitude + "'>🗺 Get Directions</a>"
        });

        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
</script>

</body>
</html>
<?php
include 'db_connect.php';
$query = "SELECT * FROM events";
$result = mysqli_query($conn, $query);
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Event Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #a6c0fe, #f68084);
            font-family: 'Poppins', sans-serif;
        }
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .container {
            margin-top: 50px;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-3">🎫 Live Event Map</h2>
    <p class="text-center">Explore all event venues, parking, and nearby attractions</p>
    <div id="map"></div>
    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-primary">⬅ Back to Dashboard</a>
    </div>
</div>

<script>
function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: 13.05, lng: 80.25 }
    });

    var events = <?php echo json_encode($events); ?>;

    events.forEach(function(event) {
        var marker = new google.maps.Marker({
            position: { lat: parseFloat(event.latitude), lng: parseFloat(event.longitude) },
            map: map,
            title: event.event_name
        });

        var infoWindow = new google.maps.InfoWindow({
            content: "<b>" + event.event_name + "</b><br>" + event.venue_name +
                     "<br>" + event.address +
                     "<br><a target='_blank' href='https://www.google.com/maps/dir/?api=1&destination=" + 
                     event.latitude + "," + event.longitude + "'>🗺 Get Directions</a>"
        });

        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
</script>

</body>
</html>
