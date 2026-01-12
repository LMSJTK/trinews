<?php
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


$OPENAI_API_KEY = 'SECRETSECRET';
$article = $_GET['article'];
$stmt = $pdo->prepare('SELECT message FROM article WHERE id=? LIMIT 1;');
$stmt->execute([$article]);
$num = $stmt->fetchAll();
$chat = $num[0]['message'];
//$chat  = htmlentities($chat); 
//$chat  = htmlspecialchars($chat); 
$command = 'curl https://api.openai.com/v1/images/generations -H "Content-Type: application/json" -H "Authorization: Bearer ' . $OPENAI_API_KEY . '" -d \'{"model": "dall-e-3", "prompt": "' . $chat . '", "n": 1, "size": "1024x1024" }\'';
//chats(id int, conversation_id int, user_id int, system int, message varchar(5000))
echo "<br /><hr /><br />DEBUG: $command<br /><hr /><br />";
exec($command,$ret,$out);
var_dump($ret);
var_dump($out);
echo $ret[5];
}
?>
<br />
<h1>Generate an Image</h1>
<form action="" method="GET">
<label for="token">Token</label>
<input type="text" name="token"></input>
<label for="article">article id</label>
<input type="text" name="article"></input>
<input type='submit'></input>
</form>
