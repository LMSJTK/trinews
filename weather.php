<?php
$options  = array('http' => array('user_agent' => 'trinews weatherman'));
$context  = stream_context_create($options);
$data = file_get_contents('https://api.weather.gov/gridpoints/MRX/117,81/forecast', false, $context);
// Decode the JSON data into an associative array
$array = json_decode($data, true);
// Get the periods array from the properties array
$periods = $array["properties"]["periods"];
// Loop through each period and print the name, temperature and short forecast
foreach ($periods as $period) {
    echo "<hr /><br /><strong>" . $period["name"] . "</strong>: " . $period["temperature"] . " " . $period["temperatureUnit"] . ", " . $period["shortForecast"] . "<br />";
}
?>
