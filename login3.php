<tr><td valign=top bgcolor=#CCCCCC><center><h2>Lavana Online</h2><h3>Registration</h3></center>
<?php
//Modified!
	$email = trim(strip_tags(strtolower($_POST['email'])));
	if(!$email) $email="none";

	$name = ereg_replace("[^[:alpha:]]","",trim($_POST['name']));
	$name = ucwords(strtolower($name));

    if (strlen($name) > 40)
        $_SESSION['errcreate'] = "The name '".$name."' is too long!";
    $species = $_POST['species'];
    if (strlen($name) < 3)
        $_SESSION['errcreate'] = "The name '".$name."' is too short!";

    if (!is_numeric($species)||$species<1||$species>20)
        $_SESSION['errcreate'] = "Submission Error";
	$result = mysql_query("select name from chars where name='".$name."';") or die("<br>"."Signup:".mysql_error());
	if (mysql_num_rows($result)>0)
		$_SESSION['errcreate'] = "The name ".$name." Already Exists!";
	if (!$_SESSION['errcreate'])
	{
		$Arbitrary = mysql_query(
			"INSERT INTO chars (name, password, x,y, species, travel, hunting, pvp, fp, hp, fpm, hpm, str, item, inv, ko, nopvp, last, email) VALUES('" . $name . "', '" . md5($_POST['pwd']) . "', " .rand(1,100). ", " .rand(1,100). ", " . $species . ", 0, 0, 0, 0, 50, 50, 50, 2, 0, 0, 0, 0, ".time().", '" . $email . "')") or die(mysql_error());

		echo "<font color=green>Registration Successful!</font><br>";
		echo "Name: ".$name."<br><a href='index.php'>Continue to Lavana!</a>";
	}else{
		echo "<font color=red>Registration Failed!</font><br><font color=red>";
		echo $_SESSION['errcreate']."</font><br><a href='index.php'>Back to Lavana!</a>";
	}
?>
</td></tr></table>
