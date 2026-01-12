<?php
require 'vendor/autoload.php';
use Httpful\Request;
$sources = array('kingsport.xml', 'bristol.xml', 'johnsoncity.xml');
foreach($sources AS $source) {
$xml = simplexml_load_string(file_get_contents($source));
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
					$finalUrl = getFinalUrl($link);
					echo "\r\n\r\n----------\r\n\r\n";  
					echo "\r\nTitle: $title \r\n Original URL: $link\r\n";
					echo "Final URL: $finalUrl\r\n";
					//Scrape the final URL
					$out = null;
					$ret = null;
					//$txt = "\r\n********** **********\r\nArticle title: $title\r\nArticle URL: $finalUrl\r\nRss Description: $description\r\nSTART EXTRACTED CONTENT: \r\n";
					//$file = file_put_contents('autosources.txt', $txt.PHP_EOL , FILE_APPEND | LOCK_EX);
					//$file = file_put_contents('autosources.txt', $txt.PHP_EOL , FILE_APPEND | LOCK_EX);
					exec("python3 scrape.py $finalUrl", $out, $ret);
					if($out[0]=='failed') {
						echo "\r\nNO CONTENT! Skipping $title from $finalUrl at source $source\r\n";
					} else {
						$txt = "\r\n*BEGIN $title*\r\nText: \r\n";
						foreach($out AS $output) {
							$txt .= $output;
						}
						echo "\r\nAdding title $title from link $link ($finalUrl) at source $source.";
						echo "\r\n\r\n----------\r\n\r\n";  
						$txt .= "\r\n*END $title*";
						$file = file_put_contents('autosources.txt', $txt.PHP_EOL , FILE_APPEND | LOCK_EX);
					}
				}
			$j++;
			}
		}
	}
	$i++;
}
}
exec("awk -i inplace '$2' autosources.txt");
function getFinalUrl($url) {
	exec("curl -Ls -o /dev/null -w %{url_effective} $url", $out, $ret);
	$finalUrl = $out[0];
    return $finalUrl;
}
?>
