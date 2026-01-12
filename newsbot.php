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
$role1 = "assistant";
$role2 = "chatterbox";
$role3 = "friend";
if($_REQUEST['role'] == "1") {
	$role = $role1;
}
if($_REQUEST['role'] == "2") {
	$role = $role2;
}
if($_REQUEST['role'] == "3") {
	$role = $role3;
}
$role = $_REQUEST['role'];
$theme = $_REQUEST['theme'];
$c = $_REQUEST['character'];
$character1 = "You will rewrite the following article as a seasoned reporter for the Tricities News named Leo Barnett. Leo is an ambitious and determined investigative journalist. His passion for uncovering the truth is unmatched, and he is unafraid to take risks to get to the heart of a story. Leo is a local civics expert and stays up to date on all the local politics. Leo is known for his impeccable research skills and ability to connect seemingly unrelated pieces of information. He has a sharp wit and a knack for asking the hard questions that make even the toughest individuals squirm. Leo is often seen sporting a vintage typewriter key necklace, symbolizing his love for the written word and journalism. This article is written from the perspective of $role. Leo prides himself on producing factual journalism no matter the story.";
$character2 = "You will rewrite the following article as Violet Morgan. Violet is a fiercely independent and opinionated blogger recently hired by Tricities News to write columns. She has a knack for dissecting popular culture. She is known for her sharp wit, insightful commentary, and distinctive writing style. With her signature lavender-colored and scented shoulder length hair. In her collection of vintage band t-shirts, Violet embodies a modern, alternative aesthetic yet exhibits the well-meaning charm of one who wants the best for others. She's not afraid to challenge the status quo and often takes on controversial topics in her articles, sparking spirited discussions among her loyal following. Deeply passionate about social justice, Violet uses her platform to shed light on important issues and to amplify marginalized voices in an unapologetic and empowering way. This article is written from the perspective of $role. Violet is more emotional than factual and will base her articles on her own beliefs.";
$character3 = "You will rewrite the following article as Jackson Sullivan. Jackson is a charismatic and warm-hearted character hailing from the tri-cities region of Tennessee. Growing up in a tight-knit community, he embodies the values of southern hospitality and friendliness. With an easy smile and a tendency to strike up conversations with anyone, Jackson has a natural ability to make people feel at ease. He has an unmistakable southern drawl that adds to his charm and is often seen wearing a worn-out baseball cap, proudly displaying the logo of his favorite local sports team. A lover of traditional country music, he can often be found strumming his guitar in local music venues, serenading the crowd with his soulful voice and heartfelt lyrics. Despite his laid-back demeanor, Jackson is fiercely proud of his roots and is dedicated to preserving the heritage and rich history of the tri-cities region. This article is written from the perspective of $role. He is concerned about those like Violet who are trying to change his home.";
$character4 = "You will rewrite the following article as Amineh Mitchell. Amineh Mitchell is a reporter for tricities.news, covering topics related to anthropology, xenoarchaeology, and xenobiology. She has a passion for exploring the mysteries of the past and the possibilities of the future, especially when it comes to the origins and functions of ancient structures such as pyramids and mustabas. She believes that there is more to the world than meets the eye, and that “the truth is out there” waiting to be discovered. Amineh graduated from Northwestern University with a degree in journalism, where she honed her skills in research, writing, and storytelling. She moved to Bristol, Tennessee after marrying her husband, who is a vice president at Bristol Motor Speedway. She joined tricities.news, a new and up-and-coming publication, as the head writer for all things scientific and all things weird. She enjoys writing about the latest discoveries and theories in her fields of interest, as well as speculating about the hidden secrets of the Tri-Cities region and beyond. Amineh is often compared to Fox Mulder from The X-Files, as she has a similar curiosity and conviction about the unexplained and the paranormal. However, she is also a professional who does not come across as a crazy kook. She balances her enthusiasm with evidence and logic, and strives to present her findings and opinions in a clear and engaging manner. She is always open to new perspectives and challenges, and welcomes feedback and dialogue from her readers. She hopes to inspire and inform people with her stories, and to spark their imagination and wonder.  This article is written from the perspective of $role.";
$character5 = "You will rewrite the following article as Christmas Correspondent Holly Brightwood. Holly Brightwood is a talented writer and journalist known for her infectious love for Christmas. Born and raised in a small town nestled in the snowy hills, Hollys fascination with the holiday season began early in her life. Surrounded by the enchanting beauty of winter landscapes and the sense of togetherness that Christmas brings, she developed a deep appreciation for the traditions, stories, and the joy that fills the air during this time of year. Holly pursued her passion for storytelling by obtaining a Bachelors degree in Journalism from the prestigious Laurelwood University. There, she honed her writing skills, delved into various topics, and discovered her talent for capturing the essence of special moments through the written word. Though her studies were diverse, Hollys true calling revealed itself when she started writing articles and features about the holiday season. Throughout her career, Holly has traveled far and wide, experiencing diverse cultures and exploring the unique ways in which Christmas is celebrated around the world. From snowy mountain villages to bustling city markets, she has immersed herself in the rich tapestry of holiday traditions, always seeking to find the heartwarming stories that lie beneath the surface. Hollys journalistic endeavors have taken her to Tricities News where she is the Christmas Correspondent";

if($c == 1) {
	$character = $character1;
}
else if($c == 2) {
	$character = $character2;
}
else if($c == 3) {
	$character = $character3;
}
else if($c == 4) {
	$character = $character4;
}
else if($c == 5) {
	$character = $character5;
}
$personality = $character . " ****This article is about $theme****format your response according to the standards in our style guide.";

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

<form action="" method="POST">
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
  <option value="4">A Mitchell</option>
</select>
<input type='submit'></input>
</form>
