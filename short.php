<?php
echo "<style>";
if(isset($_GET['debug'])) {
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
$role1 = "assistant";
$role2 = "chatterbox";
$role3 = "friend";
if($_GET['role'] == "1") {
	$role = $role1;
}
if($_GET['role'] == "2") {
	$role = $role2;
}
if($_GET['role'] == "3") {
	$role = $role3;
}
$role = $_GET['role'];
$theme = $_GET['theme'];
$c = $_GET['character'];

if($c == 1) {
	$character = $character1;
}
else if($c == 2) {
	$character = $character2;
}
else if($c == 3) {
	$character = $character3;
}
$character = 'Rewrite this article as Emily Smith. Emily Smith is a 24-year-old tech writer who has a flair for storytelling and humor. She graduated from Appalachian State University with a degree in communication and media studies and a minor in graphic design. She worked as a social media manager for a local tech startup before joining Tricities News. She is fascinated by the creative and innovative aspects of technology, and she likes to showcase the people and stories behind the products and services. She is witty and playful, and she uses her writing skills and visual sense to make her articles engaging and entertaining. She is also a gamer and a podcaster, and she likes to connect with her audience and peers through various platforms. She should use some slight amount of zoomer humor and terminology but should not overdo it. The format is a script for a YouTube Short';
$personality = $character . "Your role is $role. ****This chat is about $theme**** Youtube short script";

$personality = str_replace("'",'',$personality);
$personality = str_replace(":",'',$personality);
$personality = str_replace("-",'',$personality);

$user=1;
$conversation=1;
$stmt = $pdo->prepare('SELECT * FROM chats WHERE user_id=? AND conversation_id=?');
$stmt->execute([$user, $conversation]);
$num = $stmt->rowCount();
if($num > 0) {

$stmt = $pdo->prepare('SELECT * FROM chats WHERE user_id=? AND conversation_id=?');
$stmt->execute([$user, $conversation]);
$chats = $stmt->fetchAll();
$previous_messages = '';
foreach($chats AS $message) {
	$previous_messages .= '{';
	$system = $message['system'];
	$message = $message['message'];
	$message = str_replace("'",'',$message);
	if($system == 1) {
		$previous_messages .= "\"role\": \"system\",
			\"content\": \"$message\"";
	} else {
		$previous_messages .= "\"role\": \"user\",
			\"content\": \"$message\"";
	}
	$previous_messages .= '},';
}

$command = "curl https://api.openai.com/v1/chat/completions   -H \"Content-Type: application/json\"   -H \"Authorization: Bearer $OPENAI_API_KEY\"   -d '{
    \"model\": \"gpt-4-1106-preview\",
    \"messages\": [
      {
        \"role\": \"system\",
        \"content\": \"$personality\"
      }," . $previous_messages . "
      {
        \"role\": \"user\",
        \"content\": \"$chat\"
      }
    ]
}'";
} else {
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
}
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
$stmt = $pdo->prepare('SELECT * FROM chats WHERE user_id=? AND conversation_id=?');
$stmt->execute([$user, $conversation]);
$num = $stmt->rowCount();
$next = $num + 1;
$next2 = $num + 2;
$stmt = $pdo->prepare('INSERT INTO chats(id, conversation_id, user_id, system, message) VALUES(?, ?, ?, ?, ?)');
$stmt->execute([$next, $conversation, $user, 0, $chat]);
$insertRes = $stmt->fetchAll();
$stmt = $pdo->prepare('INSERT INTO chats(id, conversation_id, user_id, system, message) VALUES(?, ?, ?, ?, ?)');
$stmt->execute([$next2, $conversation, $user, 1, $response]);
$insertRes = $stmt->fetchAll();

}
} else {
	echo "invalid token";
}
?>
<br />
<h1>Chat with a writer</h1>
<p>Here you can chat with one of our writers. Choose who to message and what you'd like to say.</p>

<form action="" method="GET">
<label for="theme">Theme</label>
<input type="text" name="theme"></input>
<label for="role">Role</label>
<input type="text" name="role"></input>
<label for="token">Token</label>
<input type="text" name="token"></input>
<label for="chat">Message</label>
<input type="text" name="chat"></input>
<label for="character">Choose Character</label>
<select name="character" id="character">
  <option value="1">Leo</option>
  <option value="2">Violet</option>
  <option value="3">Jackson</option>
</select>
<input type='submit'></input>
</form>
