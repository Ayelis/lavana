<?php
  error_reporting(0);
  session_start();
  header('Content-Type:text/html; charset=UTF-8');
  
  //Connect to the database
  $conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or $err=mysql_error();
  if(!$err)
    mysql_select_db('accursed', $conn) or die("B:".mysql_error());
  //Figure out what page the user is requesting, and set a variable
  //For more details, check the lavana.panels page
  if($_GET['showchar'])
    $showchar=$_GET['showchar'];
  else if($_SERVER['QUERY_STRING'])
    $area = strtolower($_SERVER['QUERY_STRING']);
?>
<html>
  <head>
    <title>Lavana Online!</title>
    <meta http-equiv="Content-Style-Type" content="text/css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style type="text/css">
      body {
        margin:0px;text-align: center; font-family:Verdana;
      }
      table {
        font-size:12;
      }
      #contents {
        margin: 0 auto;z-index: 1;position: relative;width: 100%;
      }
    </style>
  </head>
  <body background=star.jpg bgcolor=black text=black link=blue alink=blue vlink=blue>
<?php
      
      include('functions.php');
      include('lavana.login.php');
      include('lavana.navbar.php');

      //-Header------------------------------------
      echo '<table width=640 height=480 border=0 background="ocean.jpg" cellpadding=0 cellspacing=0 bgcolor=#0099FF>';

      //-Database Trauma Repair
      if($_SESSION['Lid'] && $_SESSION['Lspecies']==0){
        if($_POST['species'])
          include('login5.php');
        else
          include('login4.php');
        die();
      }

      //If you request an information panel
      if($showchar||$_GET['mob']||$_GET['show']||$area=="faq"||$area=="ranks"||$area=="creatures"||$area=="species"||$area=="players"||$area=="screens"||$area=="contact"||$area=="map"){

        include('lavana.panels.php');

      //If you should be on the map screen (needs moar security!)
      }else if($login||$_SESSION['Lid']||$_SESSION['Lid']&&(($_GET['x']&&$_GET['y'])|| $_GET['eat']||$_GET['heal']||$_GET['get']||$_GET['drop']||$_GET['atk']||$_GET['attack']||$_GET['pvp'])){

        include('lavana.system.php');

      //Register account
      }else if($_POST['pwd2']&& $_POST['pwd']&& $_POST['pwd2']==$_POST['pwd']&&(!$_POST['email']||mailcheck($_POST['email']))){

        include('login3.php');

      //Login account
      }else if(!$_SESSION['Lname']&& ($_POST['pwd']&&$_POST['name'])&& strlen($_POST['name'])<21&& strlen($_POST['name'])>2){

        include('login2.php');

      //Show login page
      }else{
        ?>
    <tr><td valign=top bgcolor=#CCCCCC><center><img src=lavana.jpg width=400 height=160 title="Lavanian Sunset"></center>
      <p style="margin:5px;padding:0px;">
        Lavana Online is a browser-based multiplayer game, built in only 24 hours, based in the <nobr><a href="http://unorthodoxcreativity.com/darkwars/lavana">Tri-System world of Lavana</a></nobr>.
        Though your player can not talk, you can cooperate or compete with other players, fight alien species, and grow as a character.
      </p>
      <hr />
      <p style="margin:0px auto;padding:0px;width:500px;">
      Type a name and password in the fields below to <b>sign up</b> for a new account, <nobr>or to <b>log in</b> to your existing account.</nobr><br />
      <?php echo '<font color=red>'.$loginerror.'</font>'; ?>
      <table border=0 cellpadding=0 cellspacing=0><form action="index.php" method="POST">
        <tr><td>Name:</td><td><input name=name type=text maxlength=20 value="<?php echo cleanname($_POST['name']);?>"></td></tr>
        <?php if($_POST['name']&& ($_POST['name']!=cleanname($_POST['name'])|| strlen($_POST['name'])>20|| strlen($_POST['name'])<3))
  echo "<font color=red>Names must be 3-20 letters long, and without numbers, spaces, or punctuation.</font>"; ?>
        <tr><td>Password:</td><td><input name=pwd type=password></td></tr>
        <tr><td colspan=2><input type=submit value="Signup / Login!"></td></tr>
        </form></table>
      </p>
      <hr />
      <p style="margin:5px;padding:0px;">
        <b>New News:</b>
        <br>January 27, 2014: Why not Lavana? After a short (five year) hiatus, the world of Lavana has returned to the digital realm!
        <br>
        <br><i>Insert hiatus here...</i>
        <br>
        <br>November 13, 2009: Magus borrowed the database architecture to start work on Accursed Tower...
        <br>
        <br>November 17: Would you like to test the game without signing up? Feel free to use the following name and password: <i>test</i>
        <br>
        <br>May 03: We have made a few game-balancing changes, so that people don't get bored. If this is any inconvenience, we regretfully apologize.
        <br>
        <br>April 19-30: Updating the graphics and other non-gameplay-essential code; We can honestly say that the "1.25 milestone" has been reached. We have added action icons, and prevented MOBs from taking new users by surprise. GMs also have map editing capabilities. Working on some graphics, and a worldwide map feature, and SQL optimization.
        <br>
        <br>April 16-18, 2007: Planning for "Lavana Online: Game in a Day" commences, April 16th.
        <br>1200h: Started work on the game on the 17th.
        <br>2400h: Took a 12 hour break.
        <br>1200h: Resumed work on the game on the 18th.
        <br>2400h: Finished PvP.
        <br>Game In A Day complete!
      </p>
      </td></tr></table>
    <?php } ?>
  </center>
  </body>
</html>
<?php
      /*
      -----1.25-----
      *Admin Panel!
      *Add sections
      *Create map image
      *Add graphic tiles
      *NPCs Attack
      *Add species bios on Signup?
      *Add graphic actions/Alt Text?
      -----1.25 24h+ Bugfixes-----
      *PvP does damage!!
      *10hp at death
      *Map hack bug - Go off edges with a refresh
      *PvP bug - PvP doesn't award rank, nor deduct hp
      *Half-moved after PvP - Moved in session, not in database?!
      *Move all mobs from square when logging in!
      *Fix SQL->Array
      *Secure SQL/PC Names: No numbers, spaces, etc...
      -----1.5-----
      *GMs can edit map!
      *Login screen tells you "bad password" but not "name is weird"?
      *Screenshots page
      *On map; Turn icon Gray for 10 mins inactivity.
      *Flee Routine: not onto Ocean/Lake tiles...
      *No PCs on Oceans
      *GMs on Oceans/Lakes
      *Most PCs not on Lakes...
      *Don't show fight icon for Offline, Red
      *(nopvp/ko tags)
      -----1.5b-----
      *Recover accounts
      *Preda flee
      *Link Lore
      *Name change
      *Closest heal
      *Red iCreatures
      *No arrows on sleep
      *Truncate long lists
      
      -----1.5c-----
      Cave portals
      Generate better map - Multiple Continents...
      Add graphics for Nut/Egg/Islands/Rivers/Deltas/Jungles/creatures/caves?
      Map used as background for new player location screen
      Add species graphics on Signup?
      -----1.75-----
      Add speak/tell/emoticons
      NPCs Move&Eat carc2,3,9
      NPC Ranks?
      Buddy lists!
      -----2.0-----
      Generate better map - Multi-D: Cave systems...
      */
?>