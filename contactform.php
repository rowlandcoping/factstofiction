<?php

$path = $_SERVER['DOCUMENT_ROOT'];
$config = "$path"."/config.php";
require_once($config);

$section = 'profile';
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO contactform (section, name, email, phone, message) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $section, $name, $email, $phone, $message);
if ($stmt->execute()===TRUE) {
	echo "<p>Your comment has now been successfully submitted.</p><p>Thanks for your feedback, it's totally appreciated - I'll be in touch soon!</p>";
}else {$message="Noooooooo";}

mysqli_close($conn)
?> 