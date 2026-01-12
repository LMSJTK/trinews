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
	$first = $_REQUEST['first'];
	$last = $_REQUEST['last'];
	$characters = '0123456789ABCDEF';
    	$charactersLength = strlen($characters);
	$randomString = '';
	$saltlength = 8;
    	for ($i = 0; $i < $saltlength; $i++) {
    	    $randomString .= $characters[random_int(0, $charactersLength - 1)];
    	}
	$salt = $randomString;
	$pswd = $_REQUEST['pswd'];
	$salted = $salt . $pswd;
	$password = password_hash($salted, PASSWORD_BCRYPT);
	echo "INSERT INTO user(email,first,last,password,salt) VALUES($email,$first,$last,$password,$salt);";
	$stmt = $pdo->prepare('INSERT INTO user(email,firstname,lastname,password,salt) VALUES(?,?,?,?,?);');
	$stmt->execute([$email,$first,$last,$password,$salt]);
	$res = $stmt->fetchAll();
	var_dump($res);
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
  <form method="POST" action="register.php">
    <div class="mb-3 mt-3">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
    </div>
    <div class="mb-3 mt-3">
      <label for="first">First Name:</label>
      <input type="first" class="form-control" id="first" placeholder="Enter first name" name="first">
    </div>
    <div class="mb-3 mt-3">
      <label for="last">Last Name:</label>
      <input type="last" class="form-control" id="last" placeholder="Enter last name" name="last">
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
