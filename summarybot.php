<?php
echo "<style>";
if(isset($_REQUEST['debug'])) {
	echo ".debug { display: block }";
} else {
	echo ".debug { display: none }";
}	
echo "</style>";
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
$additional_pre = $_REQUEST['pre'];
$additional_post = $_REQUEST['post'];
$character = "$additional_pre You have been hired to summarize articles coming in from the feed. You enjoy data and learning. You have a very facts-based and frank way of writing that others find very useful and important in achieving objective and balanced reporting. Your goal is to read the text from the feed and aggregate any stories which are about the same topic. You then summarize the stories and categorize them according to your best judgement into one of the following categories: government / politics, education, health, the environment, economy, business, fashion, entertainment, sports, and unusual events. Please keep your summarys fact-focused and brief in the characteristic newshound style our writers have come to expect from you.";
$personality = $character . "please format your response according to the standards in our style guide. $addutional";

$personality = str_replace("'",'',$personality);
$personality = str_replace(":",'',$personality);
$personality = str_replace("-",'',$personality);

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

<form action="" method="POST">
<label for="pre">Additional pre prompt (example: biography)</label>
<input type="text" name="pre"></input>
<label for="post">Additional post prompt (example: specific directions for summary)</label>
<input type="text" name="post"></input>
<label for="token">Token</label>
<input type="text" name="token"></input>
<label for="chat">Message</label>
<input type="text" name="chat"></input>
<input type='submit'></input>
</form>
