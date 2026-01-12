<?php
header('Access-Control-Allow-Origin: http://tricities.news:3000');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, Authorization, Origin');
if($_REQUEST['token'] == 'jtk5292') {
$host = '127.0.0.1';
$db   = 'trinews';
$user = 'master';
$pass = 'SECRETSECRET';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, $user, $pass, $options);


if(isset($_REQUEST['chat'])) {
$OPENAI_API_KEY = 'SECRETSECRET';
$chat = $_REQUEST['chat'];
$chat  = htmlentities($chat); 
$chat  = htmlspecialchars($chat); 
$chat  = str_replace("'",'',$chat); 
$chat  = str_replace('"','',$chat); 
$len = strlen($chat);
$chattrim  = substr($chat,$len-300,$len); 
$command = 'curl https://api.openai.com/v1/images/generations -H "Content-Type: application/json" -H "Authorization: Bearer ' . $OPENAI_API_KEY . '" -d \'{"model": "dall-e-3", "prompt": "' . $chattrim . '", "n": 1, "size": "1024x1024" }\'';
//chats(id int, conversation_id int, user_id int, system int, message varchar(5000))
//echo "<br /><hr /><br />DEBUG: $command<br /><hr /><br />";
exec($command,$ret,$out);
//var_dump($ret);
//var_dump($out);
// Assuming $ret is the array as shown above

// Concatenate the array elements into a single JSON string
$jsonString = implode($ret);

// Decode the JSON string to a PHP array
$jsonArray = json_decode($jsonString, true);

// Access the 'url' from the decoded array
$imageUrl = $jsonArray['data'][0]['url'];

// Now you have the URL and can use it as needed
echo $imageUrl;
}
} else {
?>
<br />
<h1>Generate an Image</h1>
<form action="" method="GET">
<label for="token">Token</label>
<input type="text" name="token"></input>
<label for="chat">Image prompt</label>
<input type="text" name="chat"></input>
<input type='submit'></input>
</form>
<?php } ?>
