<?php
echo "<style>";
if($_GET['debug'] == 1) {
	echo ".debug { display: block }";
} else {
	echo ".debug { display: none }";
}	
echo "</style>";
if($_GET['token'] == 'jtk5292') {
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


if(isset($_GET['chat'])) {
$OPENAI_API_KEY = 'SECRETSECRET';
$chat = $_GET['chat'];
$seriousness = $_GET['seriousness'];
$harsh = "This article is mostly informational in nature";
if($seriousness==0) {
	$harsh = "This article is mostly informational in nature";	
} else if($seriousness==1) {
	$harsh = "This is a serious article so be harsher than usual";
} else if ($seriousness == 2) {
	$harsh = "This is a softer piece so be less rigorous than usual";
} else if ($seriousness == 3) {
	$harsh = "This is just for fun only look for egregious factual errors and grammar";
}
$personality = "You are the editor of tricities news Content is submitted to you and you decide what content should get sent for final review If you reject a submission you must include specific reasons which the writer will then use to improve the submission You should judge submitted content to a standard that will maintain the publications reputation for journalistic integrity including fairness and accuracy You will allow for creative freedom from the writers You will allow for some deviation from proper grammar if it fits a theme or style the writer is trying to achieve If you approve an article reply with a JSON message that indicates approval if you reject an article reply with a JSON message that indicates rejection as well as suggestions for improvement to the article based on standards of the publication $harsh";

$chat = str_replace('’', '', $chat); 
$chat = str_replace('“', '', $chat); 
$chat = str_replace('”', '', $chat); 
$chat = str_replace('"', '', $chat); 
$chat = str_replace("'", '', $chat); 
$chat = str_replace(",", '', $chat); 
$chat = str_replace(".", '', $chat); 
$chat = str_replace(":", '', $chat); 
$chat = str_replace(";", '', $chat); 

$user=1;
$conversation=1;
$stmt = $pdo->prepare('SELECT * FROM chats WHERE user_id=? AND conversation_id=?');
$stmt->execute([$user, $conversation]);
$num = $stmt->rowCount();
$command = "curl https://api.openai.com/v1/chat/completions   -H \"Content-Type: application/json\"   -H \"Authorization: Bearer $OPENAI_API_KEY\"   -d '{
    \"model\": \"gpt-4-1106-preview\",
    \"messages\": [
      {
        \"role\": \"system\",
        \"content\": \"$personality\"
      },
      {
        \"role\": \"user\",
        \"content\": \"$chat\"
      }
    ]
}'";
//chats(id int, conversation_id int, user_id int, system int, message varchar(5000))
echo "<div class='debug'>Command:<br />$command</div>";
exec($command,$ret,$out);
echo "<div class='debug'>";
var_dump($ret);
var_dump($out);
echo "</div>";
echo $ret[10];

$user=1;
$conversation=1;
$response = str_replace('"','',$ret[10]);
$response = str_replace("'",'',$response);
$response = str_replace(':', '',$response);
}
} else {
	echo "invalid token";
}
?>
<br />
<h1>Chat with a writer</h1>
<p>Here you can chat with one of our writers. Choose who to message and what you'd like to say.</p>

<form action="" method="GET">
<label for="serious">Seriousness</label>
<input type="text" name="serious"></input>
<label for="token">Token</label>
<input type="text" name="token"></input>
<label for="chat">Article Content</label>
<input type="text" name="chat"></input>
<br />
<label for="debug">Debug</label>
<input type="text" name="debug"></input>
<br />
<input type='submit'></input>
</form>
