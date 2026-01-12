<?php
echo "<h1>Johnson City Headlines</h1>";
echo "<br /><a href='http://tricities.news'>Go Back</a>";
$xml = simplexml_load_string(file_get_contents("johnsoncity.xml"));
$json = json_encode($xml);
$array = json_decode($json,TRUE);
$i = 0;
foreach($array AS $arr) {
	if($i==1) {
		$j = 0;
		foreach($arr AS $story) {
			if(is_array($story)) {
				$k = 0;
				foreach($story AS $parts) {
					$title =  $parts["title"];
					$link =  $parts["link"];
					$source =  $parts["source"];
					$description =  $parts["description"];
					$pubDate =  $parts["pubDate"];
					if($k>0) { echo "<br /><hr /><br />"; } 
					echo "<div><a href='$link'>$title</a><br /><p>$description</p><br /><i>Source: $source<br />Published $pubDate</i><div>";
					$k++;
				}
			$j++;
			}
		}
	}
	$i++;
}
?>
