<?php 

$con = mysql_connect("localhost", "cookeryc_rowland", "uTyTzf=Ha]h6");
if (!$con)
  {
  die('Could not connect: ' . mysql_error());
  }

mysql_select_db("cookeryc_f2fcomments");
 

$sql="INSERT INTO contactform (section, name, email, phone, message)
VALUES
('lifestyle','$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[message]')";

if (!mysql_query($sql,$con))
  {
  die('Error: ' . mysql_error());
  }
echo "<p>Your comment has now been successfully submitted.</p><p>Thanks for your feedback, it's totally appreciated - I'll be in touch soon!</p>";

mysql_close($con)
?> 