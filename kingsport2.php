<?php
echo "<h1>Kingsport Headlines</h1>";
echo "<br /><a href='http://tricities.news'>Go Back</a>";
$xml = simplexml_load_string(file_get_contents("kingsport.xml"));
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
					exec("python3 scrape.py $link >> sources.txt", $out, $ret);
					var_dump($out);
					var_dump($ret);
					echo "\r\n\r\n----------\r\n\r\n";  
					echo "Adding title $title from link $link at source $source.";
				}
			$j++;
			}
		}
	}
	$i++;
}
?>
