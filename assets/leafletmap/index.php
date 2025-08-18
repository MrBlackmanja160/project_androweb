<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<!-- LEAFLET MAP -->
<link rel="stylesheet" href="leaflet/leaflet.css">
<!-- Make sure you put this AFTER Leaflet's CSS -->
<script src="leaflet/leaflet.js"></script>

<!-- LEAFLET ESRI -->
<script src="leaflet/esri-leaflet.js"></script>

<!-- LEFLET FULLSCREEN -->
<!-- Leaflet full screen control -->
<script src="leaflet/leaflet-fullscreen/Control.FullScreen.js"></script>
<link rel="stylesheet" href="leaflet/leaflet-fullscreen/Control.FullScreen.css">

<!-- CUSTOM SCRIPT -->
<script src="js/map.js"></script>

<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }

    .text-center {
        text-align: center;
    }

    #map {
        margin: 0 auto;
        width: 800px;
        height: 600px;
    }
</style>

<h1 class="text-center">LEAFLET MAP TEMPLATE</h1>
<div id="map" style=""></div>

<script>
    $(document).ready(function() {
        initMap();
        placeMarkerAt({
            position: [-7.532935940217618, 110.6013236490917],
            title: "Hello",
            description: "Wow! A Marker!"
        });
    });
</script>

<?php
function isValidDate($date)
{
    $result = !empty($date) && !preg_match('/^[0]+\D[0]+\D[0]+$/', $date);
    return $result;
}

function sign($value) {
    return $value < 0 ? -1 : 1;
}

// ------------------
// ------------------
// ------------------
// ------------------

$tenggat        = 20;
$tanggal_bayar  = date('Y-m-d', strtotime('2021-11-10'));

// CALCULATE DEADLINE (EXCLUDE WEEKENDS)
echo "Bayar : ", $tanggal_bayar, "<hr>";

$deadline = $tanggal_bayar;
$counter = 0;
while ($counter < $tenggat) {
    $deadline = date('Y-m-d', strtotime($deadline . ' + 1 days'));
    $temp_dow = date('w', strtotime($deadline));

    // Exlude weekends
    if (in_array($temp_dow, [0, 6])) {
        echo "[-] ", $deadline, " | ", $temp_dow, " - SKIPPED<br>";
    } else {
        echo "[$counter] ", $deadline, " | ", $temp_dow, "<br>";
        $counter++;
    }
}

echo "<hr>Deadline : ", $deadline, "<br>";

// CALCULATE DAYS LEFT (EXCLUDE WEEKENDS)
$today = date('Y-m-d');
echo "Today : ", $today, "<hr>";

$obj_today = date_create();
$diff_today = date_diff($obj_today, date_create($deadline));
$days_left = (int)$diff_today->format("%r%a");

echo $days_left, "<hr>";
$days_left += sign($days_left);

$sign = sign($days_left);
$sisa_hari = $days_left;
$temp_date = $today;
for ($i = 0; $i < abs($days_left); $i++) {
    $temp_date = date('Y-m-d', strtotime($temp_date . ' + 1 days'));
    $temp_dow = date('w', strtotime($temp_date));

    // Exlude weekends
    if (in_array($temp_dow, [0, 6])) {
        echo "[-] ", $temp_date, " | ", $temp_dow, " - SKIPPED<br>";
        $sisa_hari -= $sign;
    } else {
        echo "[$i] ", $temp_date, " | ", $temp_dow, "<br>";
    }
}

echo "<hr>Sisa Hari : ", $sisa_hari, "<hr>";
?>