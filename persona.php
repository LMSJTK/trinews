<?php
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


// personas(id int NOT NULL AUTO_INCREMENT, personality TEXT, truename VARCHAR(255), created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (id));
if($_REQUEST['token'] == 'jtk123') {
if(isset($_REQUEST['message'])) {
$personality = $_REQUEST['title'];
$truename    = $_REQUEST['audio'];
$message  = htmlentities($personality); 
$message  = htmlspecialchars($message); 

$stmt = $pdo->prepare('INSERT INTO personas(personality, truename) VALUES(?, ?);');
$stmt->execute([$personality, $truename]);
$num = $stmt->fetchAll();
} else { echo "No message";  }
} else {
	echo "invalid token";
}

?>
<br />
<h1>Post an persona</h1>
<p>Put in your persona here</p>

<form action="" method="POST">
<label for="truename">Persona Truename</label>
<input type="text" name="truename"></input>
<label for="personality">Personality Prompt</label>
<input type="text" name="personality"></input>
<input type="hidden" name="token" value="jtk123" />
<input type='submit'></input>
</form>

<br /> <hr /> <br />
<h1>Existing personas</h1>
<p>WHo is who?</p>

<?php
$stmt = $pdo->prepare('SELECT * FROM personas;');
$stmt->execute([]);
$num = $stmt->fetchAll();
foreach($num AS $persona) {
	echo $persona['truename'];
}
?>
