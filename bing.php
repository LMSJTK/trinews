<?php
// Get the query term from the command line argument
$query = $argv[1];

// Set the URL and the query parameters
$url = "https://www.bing.com/search";
$params = array(
    "q" => $query,
    "form" => "QBLH",
    "sp" => "-1",
    "ghc" => "1",
    "lq" => "0",
    "pq" => $query,
    "sc" => "11-7",
    "qs" => "n",
    "sk" => "",
    "cvid" => "",
    "ghsh" => "0",
    "ghacc" => "0",
    "ghpl" => "",
    "showconv" => "1"
);

// Build the query string from the parameters
$query_string = http_build_query($params);

// Append the query string to the URL
$url .= "?" . $query_string;

// Initialize a new cURL resource
$ch = curl_init($url);

// Set the options for the cURL request
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response instead of printing
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); // Disable SSL host verification
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // Disable SSL peer verification

// Execute the cURL request and get the response
$response = curl_exec($ch);

// Close the cURL resource
curl_close($ch);

// Print the response
echo $response;
?>

