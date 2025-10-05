<tr><td valign=top bgcolor=#CCCCCC><center><h2>Contact GMs</h2></center>
If you have any questions, comments, suggestions, or bugs to report, contact us using the form below. Please include an email address if you would like a personal reply. If there is a bug, please describe, in detail if possible, the steps required to reproduce the bug, and how severe the bug is. (If your character gets stuck, and cannot progress for more than 10 minutes, this is a "High Priority Bug". However if a "Healer Nut" shows up as a "Steak", this is a "Low Priority Bug".)<br><br>
<?php

session_start();
$conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or die(mysql_error());
mysql_select_db('accursed', $conn) or die(mysql_error());

  if($_POST['bod']){
    $from=addslashes($_POST['from']);
    $subj=addslashes($_POST['sub']);
    $bod=addslashes($_POST['bod']);
      $query=mysql_query("INSERT INTO msg (msgfrom, msgto,subject,body,sent) VALUES('".$_SESSION['active']."','1','LO-".$from.$subj."','".$bod."',NOW())")or die(mysql_error());
      $query=mysql_query("INSERT INTO msg (msgfrom, msgto,subject,body,sent) VALUES('".$_SESSION['active']."','2','LO-".$from.$subj."','".$bod."',NOW())")or die(mysql_error());
      echo "<b><font color=green>Message Sent to Lavana GMs</font></b><br>";
  }else if($_POST['sub']){
    echo "<b><font color=red>Empty Message Not Sent</font></b><br>";
  }

?>
  <b>Compose</b>:<br>
  <table><form method=post action="?contact">
  <tr><td valign=top>To</td><td>Lavanian GMs</td></tr>
  <tr><td>From</td><td><input disabled type=text name=from maxlength=255 size=30 value="<?php
echo $_SESSION['Lname'];
?>"></td></tr>
  <tr><td>Subject</td><td><input type=text name=sub maxlength=255 size=30 disabled></td></tr>
  <tr><td>Body</td><td><textarea name=bod rows=10 cols=45 disabled></textarea></td></tr>
  <tr><td colspan=2><input type=submit value="Request Assistance" disabled></td></tr>
  </form></table>
