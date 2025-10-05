<tr><td valign=top bgcolor=#CCCCCC><center><h2>Lavana Online</h2><h3>Registration</h3></center>
<?php
  $_SESSION['errcreate'] = "";
  $species=$_POST['species'];
    if (!is_numeric($species) || $species<1 || $species>20)
      $_SESSION['errcreate'] = "Invalid Species! <a href='javascript:window.history.back();'>Click here</a> and try again!";
  if (!$_SESSION['errcreate'])
  {
    $Arbitrary = mysql_query(
      "UPDATE chars SET x=" .rand(1,100). ",y=" .rand(1,100). ", species=" . $species . ", hp=50, fpm=50, hpm=50, str=2, last='".time()."' WHERE name='".$_POST['name']."' AND password=md5('".$_POST['pwd']."');") or die(mysql_error());

    echo "<font color=green>Re-registration Successful!</font><br>";
    echo "Name: ".$_POST['name']."<br><a href='index.php'>Continue to Lavana!</a>";
  }else{
    echo "<font color=red>Re-registration Failed!</font><br><font color=red>";
    echo $_SESSION['errcreate']."</font><br><a href='index.php'>Back to Lavana!</a>";
  }
?>
</td></tr></table>
