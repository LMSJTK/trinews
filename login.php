<!DOCTYPE html>
<html lang="en">
<head>

<?php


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

if(isset($_REQUEST['email'])) {
	$email = $_REQUEST['email'];
	$pswd = $_REQUEST['pswd'];
	$stmt = $pdo->prepare('SELECT * FROM user WHERE email=?;');
	$stmt->execute([$email]);
	$res = $stmt->fetchAll();
	$first = $res[0]['firstname'];
	$last = $res[0]['lastname'];
	$email = $res[0]['email'];
	$salt = $res[0]['salt'];
	$checkpass = $res[0]['password'];
	$salted = $salt . $pswd;
	$password = password_verify($salted, $checkpass);
	if($password) {
		session_start();
		$_SESSION["first"] = $last;
		$_SESSION["last"] = $first;
		$_SESSION["email"] = $email;
		header("Location: http://tricities.news");
	}
} else {
?>
  <title>trinews login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-3">
  <h2>Login</h2>
  <form method="POST" action="login.php">
    <div class="mb-3 mt-3">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
    </div>
    <div class="mb-3">
      <label for="pwd">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
</body>
<?php
}
?>
</html>
