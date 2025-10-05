<?php
  //Navigation bar on top of screen
  echo '<center>';
  echo "\n<table width=640 border=0 cellpadding=0 cellspacing=0 bgcolor=white><tr><td><p align=right>";
  echo "<a href='?faq'>FAQ</a> - \n";
  echo "<a href='?creatures'>Species</a> - \n";
  echo "<a href='?ranks'>Ranks</a> - \n";
  echo "<a href='?screens'>Screenshots</a> - \n";
  echo "<a href='?contact'>Contact GMs</a> - \n";

  //User is logged in
  if($_SESSION['Lid']){
    //Display their name
    echo "Logged in as <a href='?showchar=".$_SESSION['Lid']."'>".$_SESSION['Lname']."</a>. (<a href='?logout'>Logout</a>)";

    //Acquire updated user information
    $result = mysql_query("select * from chars where id='" . $_SESSION['Lid'] . "' limit 1") or die("C:".mysql_error());
    if (mysql_num_rows($result)>0){
        while ($row = mysql_fetch_array($result)){
      $_SESSION['Lid'] = 0+$row['id'];
      $_SESSION['Lfp'] = 0+$row['fp'];
      $_SESSION['Lfpm'] = 0+$row['fpm'];
      $_SESSION['Lhp'] = 0+$row['hp'];
      $_SESSION['Lhpm'] = 0+$row['hpm'];
      $_SESSION['Lko'] = 0+$row['ko'];
      $_SESSION['Linv'] = 0+$row['inv'];
      $_SESSION['Litem'] = 0+$row['item'];
      $_SESSION['Ltravel'] = 0+$row['travel'];
      $_SESSION['Lhunting'] = 0+$row['hunting'];
      $_SESSION['Lpvp'] = 0+$row['pvp'];
      $_SESSION['Lstr'] = 0+$row['str'];
      $_SESSION['Lname'] = $row['name'];
      $_SESSION['Lspecies'] = 0+$row['species'];
      $_SESSION['Lnopvp'] = 0;
    }
    }
  //User is not logged in, but on the index page
  }else if(!$_POST['pwd2']&& !$showchar&& ($area=="logout"||!$area)&& !(!$_SESSION['Lname']&& ($_POST['pwd']&& strlen(cleanname($_POST['name']))>3&& strlen(cleanname($_POST['name']))<20&& cleanname($_POST['name'])==$_POST['name']))){
    echo 'Login now to play!';
  //User is not logged in, and not on the index page... Link them!
  }else{
    echo '<a href="index.php">Login now to play!</a>';
  }
  echo "</p></td></tr></table>\n";
?>