<?php
session_start();
if(isset($_SESSION['email'])) {
	$first = $_SESSION["first"];
	$last = $_SESSION["last"];
	$email = $_SESSION["email"];
	$logged_in = true;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>TriNews TriCities TN</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/x-icon" href="trinews2.png">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-black.css">
<!--<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-blue-grey.css">-->
<link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Open+Sans'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
html, body, h1, h2, h3, h4, h5 {font-family: "Open Sans", sans-serif}
.topicon { margin-top: 25px;  }
.w3-card {
    margin-top: 0px !important;
}
.articleimg {
    width: 400px; height: 400px;
}
@media screen and (max-width: 600px) {
.articleimg {
    width: 250px; height: 250px;
}
}
</style>
</head>
<body class="w3-theme-l5">
<!-- Navbar -->
<div class="w3-top">
 <div class="w3-bar w3-theme-d2 w3-left-align w3-large">
  <a class="w3-bar-item w3-button w3-hide-medium w3-hide-large w3-right w3-padding-large w3-hover-white w3-large w3-theme-d2" href="javascript:void(0);" onclick="openNav()"><i class="fa fa-bars"></i></a>
  <a href="#" class="w3-bar-item w3-button w3-padding-large w3-theme-d4"><i class="fa fa-home w3-margin-right"></i><img src="trinews1.png" style="width:64px; height: 64px;"></img></a>
<!--  <a href="kingsport.php" class="topicon w3-bar-item w3-button w3-hide-small w3-padding-large w3-hover-white" title="News"><i class="fa fa-2xl fa-industry"></i> Kingsport</a>
  <a href="johnsoncity.php" class="topicon w3-bar-item w3-button w3-hide-small w3-padding-large w3-hover-white" title="Account Settings"><i class="fa fa-2xl fa-university"></i> Johnson City</a>
  <a href="bristol.php" class="topicon w3-bar-item w3-button w3-hide-small w3-padding-large w3-hover-white" title="Messages"><i class="fa fa-2xl fa-car"></i> Bristol</a>-->

<?php if($logged_in) { ?>
  <div class="w3-dropdown-hover w3-hide-small">
    <button class="w3-button w3-padding-large topicon" title="Notifications"><i class="fa fa-bell"></i><span class="w3-badge w3-right w3-small w3-green">3</span></button>     
    <div class="topicon w3-dropdown-content w3-card-4 w3-bar-block" style="width:300px">
      <a href="#" class="w3-bar-item w3-button">Kingsport</a>
      <a href="#" class="w3-bar-item w3-button">Johnson City</a>
      <a href="#" class="w3-bar-item w3-button">Bristol</a>
    </div>
  </div>
  <a href="#" class="w3-bar-item w3-button w3-hide-small w3-right w3-padding-large w3-hover-white" title="My Account">
    <img src="/w3images/avatar2.png" class="w3-circle" style="height:23px;width:23px" alt="Avatar">
  </a>
<?php } ?>

 </div>
</div>

<!-- Navbar on small screens -->
<div id="navDemo" class="w3-bar-block w3-theme-d2 w3-hide w3-hide-large w3-hide-medium w3-large">
  <a href="kingsport.php" class="w3-bar-item w3-button w3-padding-large">Kingsport</a>
  <a href="johnsoncity.php" class="w3-bar-item w3-button w3-padding-large">Johnson City</a>
  <a href="bristol.php" class="w3-bar-item w3-button w3-padding-large">Bristol</a>
<?php if($logged_in) { ?>
  <a href="#" class="w3-bar-item w3-button w3-padding-large">My Profile</a>
<?php } ?>
</div>

<!-- Page Container -->
<div class="w3-container w3-content" style="max-width:1800px;margin-top:80px">    
  <!-- The Grid -->
  <div class="w3-row">
    <!-- Left Column -->
<?php if($logged_in) { ?>
    <div class="w3-col m3">
      <!-- Profile -->
      <div class="w3-card w3-round w3-white">
        <div class="w3-container">
         <h4 class="w3-center">My Profile</h4>
         <p class="w3-center"><img src="/w3images/avatar3.png" class="w3-circle" style="height:106px;width:106px" alt="Avatar"></p>
         <hr>
         <p><i class="fa fa-pencil fa-fw w3-margin-right w3-text-theme"></i> Designer, UI</p>
         <p><i class="fa fa-home fa-fw w3-margin-right w3-text-theme"></i> London, UK</p>
         <p><i class="fa fa-birthday-cake fa-fw w3-margin-right w3-text-theme"></i> April 1, 1988</p>
        </div>
      </div>
      <br>
      
      <!-- Accordion -->
      <div class="w3-card w3-round">
        <div class="w3-white">
          <button onclick="myFunction('Demo1')" class="w3-button w3-block w3-theme-l1 w3-left-align"><i class="fa fa-circle-o-notch fa-fw w3-margin-right"></i> My Groups</button>
          <div id="Demo1" class="w3-hide w3-container">
            <p>Some text..</p>
          </div>
          <button onclick="myFunction('Demo2')" class="w3-button w3-block w3-theme-l1 w3-left-align"><i class="fa fa-calendar-check-o fa-fw w3-margin-right"></i> My Events</button>
          <div id="Demo2" class="w3-hide w3-container">
            <p>Some other text..</p>
          </div>
          <button onclick="myFunction('Demo3')" class="w3-button w3-block w3-theme-l1 w3-left-align"><i class="fa fa-users fa-fw w3-margin-right"></i> My Photos</button>
          <div id="Demo3" class="w3-hide w3-container">
         <div class="w3-row-padding">
         <br>
           <div class="w3-half">
             <img src="/w3images/lights.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
           <div class="w3-half">
             <img src="/w3images/nature.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
           <div class="w3-half">
             <img src="/w3images/mountains.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
           <div class="w3-half">
             <img src="/w3images/forest.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
           <div class="w3-half">
             <img src="/w3images/nature.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
           <div class="w3-half">
             <img src="/w3images/snow.jpg" style="width:100%" class="w3-margin-bottom">
           </div>
         </div>
          </div>
        </div>      
      </div>
      <br>
      
      <!-- Interests --> 
      <div class="w3-card w3-round w3-white w3-hide-small">
        <div class="w3-container">
          <p>Interests</p>
          <p>
            <span class="w3-tag w3-small w3-theme-d5">News</span>
            <span class="w3-tag w3-small w3-theme-d4">W3Schools</span>
            <span class="w3-tag w3-small w3-theme-d3">Labels</span>
            <span class="w3-tag w3-small w3-theme-d2">Games</span>
            <span class="w3-tag w3-small w3-theme-d1">Friends</span>
            <span class="w3-tag w3-small w3-theme">Games</span>
            <span class="w3-tag w3-small w3-theme-l1">Friends</span>
            <span class="w3-tag w3-small w3-theme-l2">Food</span>
            <span class="w3-tag w3-small w3-theme-l3">Design</span>
            <span class="w3-tag w3-small w3-theme-l4">Art</span>
            <span class="w3-tag w3-small w3-theme-l5">Photos</span>
          </p>
        </div>
      </div>
      <br>
      
      <!-- Alert Box -->
      <div class="w3-container w3-display-container w3-round w3-theme-l4 w3-border w3-theme-border w3-margin-bottom w3-hide-small">
        <span onclick="this.parentElement.style.display='none'" class="w3-button w3-theme-l3 w3-display-topright">
          <i class="fa fa-remove"></i>
        </span>
        <p><strong>Hey!</strong></p>
        <p>People are looking at your profile. Find out who.</p>
      </div>
    
    <!-- End Left Column -->
    </div>
<?php } ?>
    
    <!-- Middle Column -->
<?php if($logged_in) { echo '<div class="w3-col m7">'; } else { echo '<div class="w3-col m9">'; } ?>    
<!--      <div class="w3-row-padding">
        <div class="w3-col m12">
          <div class="w3-card w3-round w3-white">
            <div class="w3-container w3-padding">
              <h6 class="w3-opacity">THIS SITE IS UNDER CONSTRUCTION. IT IS NOT AN ACTIVE NEWS SITE YET. PLEASE CHECK BACK SOON.</h6>
            </div>
          </div>
        </div>
      </div>
-->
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
$stmt = $pdo->prepare('SELECT a.title, a.message, a.created, a.audio, w.byline, w.portrait FROM article AS a JOIN author AS w ON w.userid=a.userid ORDER BY a.created DESC;');
$stmt->execute([]);
$res = $stmt->fetchAll();
foreach($res AS $article)
{
	$title = $article['title'];
	$byline = $article['byline'];
	$message = $article['message'];
	$created = $article['created'];
	$audio = $article['audio'];
	$userid = $article['userid'];
	$portrait = $article['portrait'];
	
	$time = strtotime($created);
	$date = date('m-d-Y H:i:s', $time);
	$message = htmlspecialchars_decode($message);
	$text = html_entity_decode($message);
	$length = strlen($text);
	$minutes = (int)($length / 1000);
	$random = rand(1, 100);
	if($minutes <= 1) {
		$t = 1;
	} else {
		$t = $minutes;
	}
	echo '
      <div class="w3-container w3-card w3-white w3-round w3-margin"><br>
        <img src="' . $portrait . '" alt="Avatar" class="w3-left w3-circle w3-margin-right" style="width:80px">
        <span class="w3-right w3-opacity">' . $t . ' minute read</span>
        <h4>' . $title . '</h4><br><i>By ' . $byline . '</i>
        <br /><span class="w3-right w3-opacity">' . $date . '</span>
	<hr class="w3-clear">
<audio controls>
  <source src="' . $audio . '" type="audio/mpeg">
Your browser does not support the audio element.
</audio><br /><hr /><br />' . $text . '
          <div class="w3-row-padding" style="margin:0 -16px">
        </div>
        <button type="button" class="w3-button w3-theme-d1 w3-margin-bottom"><i class="fa fa-thumbs-up"></i>  Like</button> 
        <button type="button" class="w3-button w3-theme-d2 w3-margin-bottom"><i class="fa fa-comment"></i>  Comment</button> 
      </div>
';
}
?>

    
    <!-- End Middle Column -->
    </div>
    
    <!-- Right Column -->
    <div class="w3-col m3">
      <div class="w3-card w3-round w3-white w3-center">
        <div class="w3-container">
	  <h3>Upcoming Events:</h3>
<?php
include 'events.php';
?>
		
        </div>
      </div>
      <br>
      
      <div class="w3-card w3-round w3-white w3-center">
        <div class="w3-container">
          <p>Ask a Writer</p>
	  <img src="askwriter.jpeg" alt="Avatar" style="width:50%"><br>
	<?php 
if($logged_in) { include('chat.php'); } 
else { echo 'You must have an account to use this feature'; } ?>    
        </div>
      </div>
      <br>
      
      <div class="w3-card w3-round w3-white w3-padding-16 w3-center">
<?php
	include 'weather.php';
?>
      </div>
      <br>
      
      <div class="w3-card w3-round w3-white w3-padding-32 w3-center">
      </div>
      
    <!-- End Right Column -->
    </div>
    
  <!-- End Grid -->
  </div>
  
<!-- End Page Container -->
</div>
<br>

<!-- Footer -->
<footer class="w3-container w3-theme-d3 w3-padding-16">
  <h5>At Tricities News, we are passionate about bringing you the most relevant and engaging stories from your local community. We cover the events that matter to you, with a personal touch and a flair for detail. We uphold the highest standards of journalism ethics and excellence, and we strive to be accurate, fair, and balanced in our reporting. All articles are subjected to editor review before publication. Any opinions expressed may not nessecarily be reflective of the views or opinions of tricities.news and Foundational Solutions. If you have any questions, please feel free to reach out to us <a href="contact.php">on our contact page</a>.</h5>
</footer>

<footer class="w3-container w3-theme-d5">
  <p>Powered by <a href="foundational.php" target="_blank">Foundational Solutions</a></p>
</footer>
 
<script>
// Accordion
function myFunction(id) {
  var x = document.getElementById(id);
  if (x.className.indexOf("w3-show") == -1) {
    x.className += " w3-show";
    x.previousElementSibling.className += " w3-theme-d1";
  } else { 
    x.className = x.className.replace("w3-show", "");
    x.previousElementSibling.className = 
    x.previousElementSibling.className.replace(" w3-theme-d1", "");
  }
}

// Used to toggle the menu on smaller screens when clicking on the menu button
function openNav() {
  var x = document.getElementById("navDemo");
  if (x.className.indexOf("w3-show") == -1) {
    x.className += " w3-show";
  } else { 
    x.className = x.className.replace(" w3-show", "");
  }
}
</script>

</body>
</html> 

