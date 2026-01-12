<?php
//id | userid | byline | message | created | updated | title | audio
session_start();
if(isset($_SESSION['email'])) {
	$first = $_SESSION["first"];
	$last = $_SESSION["last"];
	$email = $_SESSION["email"];
	$logged_in = true;
}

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

if($_REQUEST['token'] == 'jtk123') {
if(isset($_REQUEST['message'])) {
$userid   = $_REQUEST['userid'];
$title    = $_REQUEST['title'];
$audio    = $_REQUEST['audio'];
$message  = $_REQUEST['message'];
$message  = htmlentities($message); 
$message  = htmlspecialchars($message); 

echo "INSERT INTO article(byline, title, audio, message) VALUES('$byline', '$title', '$audio', '$message');";
$stmt = $pdo->prepare('INSERT INTO article(userid, title, audio, message) VALUES(?, ?, ?, ?);');
$stmt->execute([$userid, $title, $audio, $message]);
$num = $stmt->fetchAll();
} else { echo "No message";  }
} else {
	echo "invalid token";
}

?>
<br />
<h1>Post an article</h1>
<p>Put in your article here</p>

<form action="" method="POST">
<label for="userid">Author's Userid</label>
<input type="text" name="userid"></input>
<label for="title">Title</label>
<input type="text" name="title"></input>
<label for="audio">Audio</label>
<input type="text" name="audio"></input>
<label for="message">Message</label>
<input type="text" name="message"></input>
<input type="hidden" name="token" value="jtk123" />
<input type='submit'></input>
</form>
