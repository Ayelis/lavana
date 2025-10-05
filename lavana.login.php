<?php
  //-Login Function----------------------------
  if($_POST['name']){
    //Clean it up
    $newname=cleanname($_POST['name']);
    //Set a flag. If anything goes wrong, we reset it.
    $login=true;
    //Log me in
    $result = mysql_query("select * from chars where name='" . $newname . "' limit 1") or die("C:".mysql_error());
    //Does that username exist?
    if (mysql_num_rows($result)>0)
    {
      //Process information about username
      while ($row = mysql_fetch_array($result))
      {
        if($row['password']!=md5($_POST['pwd'])){
          //Simple error checking. Username is taken, but the password was not a match
          $loginerror="Error: Account already exists: Password incorrect!<br>";
          //Something went wrong, reset the flag.
          $login=false;
          $_SESSION['Lname'] = $row['name'];
        }
        if($login){
          //Get user information from above query
          $_SESSION['Lid'] = 0+$row['id'];
          $_SESSION['Lfp'] = 0+$row['fp'];
          $_SESSION['Lfpm'] = 0+$row['fpm'];
          $_SESSION['Lhp'] = 0+$row['hp'];
          $_SESSION['Lhpm'] = 0+$row['hpm'];
          $_SESSION['Llast'] = 0+strtotime($row['last']);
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
          //The user is not on the map yet? New account!
          if (!$row['x']){
            //Let's teleport the user into the world
            list($x, $y) = findtile();
            //And save that information immediately
            $sql="update chars set x=".$x.", y=".$y." where name='" . $newname . "' limit 1";
            $result = mysql_query($sql) or die("D:".mysql_error());
            $_SESSION['Lx'] = $x;
            $_SESSION['Ly'] = $y;
          }else{
            //Get user's position
            $_SESSION['Lx'] = $row['x'];
            $_SESSION['Ly'] = $row['y'];
          }
          //Are there mobs in this tile for any reason?
          $result = mysql_query("select * from mobs where x=".$_SESSION['Lx']." and y=".$_SESSION['Ly']) or die("Lm:".mysql_error());
          while($row = mysql_fetch_array($result)){
            //Lets assume they all got scared away somehow...
            list($x, $y) = fleetile($row['x'],$row['y']);//Flee!
            $result = mysql_query("update mobs set x=".$x.", y=".$y." where id = " . $row['id']) or die("Mt:".mysql_error());
          }
        }
      }
    }else{
      //Something went wrong with the login, reset the flag.
      $login=false;
    }
  }else if($area=="logout"||!$_SESSION['Lid']){
    //We're logging out, reset the flag.
    $login=false;
    //Character clicked 'log out', which activates the no-PVP flag, hiding the player from the map
    if(!$err)
      $result = mysql_query("update chars set nopvp=1 where id='" . $_SESSION['Lid'] . "' limit 1") or die("No:".mysql_error());
    else echo "<font color=red>".$err."</font>";
    //Free memory taken by session variables
    unset($_SESSION['Lid']);
    unset($_SESSION['Lx']);
    unset($_SESSION['Ly']);
    unset($_SESSION['Lhp']);
    unset($_SESSION['Lhpm']);
    unset($_SESSION['Lfp']);
    unset($_SESSION['Lfpm']);
    unset($_SESSION['Lname']);
    unset($_SESSION['Lspecies']);
    unset($_SESSION['Llast']);
    unset($_SESSION['Lko']);
    unset($_SESSION['Linv']);
    unset($_SESSION['Litem']);
    unset($_SESSION['Ltravel']);
    unset($_SESSION['Lhunting']);
    unset($_SESSION['Lpvp']);
    unset($_SESSION['Lnopvp']);
    unset($_SESSION['name']);
    unset($_SESSION['pwd']);
  }  
?>