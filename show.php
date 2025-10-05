<?php
  $result = mysql_query("select type from items where id = " . $_GET['show']) or die(mysql_error());
  if (mysql_num_rows($result)<1)
  {
  echo "<tr><td valign=top bgcolor=#CCCCCC><center><h3>Error</h3></center>";
  echo "This does not exist.";
  }else{
          while ($row = mysql_fetch_array($result))
          {
  echo "<tr><td valign=top bgcolor=#CCCCCC><center><h2>";
  $v="</h2></center><b>Description:</b> ";
      switch($row['type']){
      case 9:
      case 1: echo "Ben Carcass".$v."This is the carcass of a <a style='text-decoration:none;' href='http://bestiary.wikidot.com/preda-ben'>Preda Ben</a>. It's rather small, but it's tasty!";break;
      case 2: echo "Carcass".$v."This is the carcass of a <a style='text-decoration:none;' href='http://bestiary.wikidot.com/helk'>Helk</a>. It's not too tasty, but it's very meaty!";break;
      case 3: echo "Carcass".$v."This is the carcass of a <a style='text-decoration:none;' href='http://bestiary.wikidot.com/quomai'>Quomai. It's rather heavy, but it's very filling!";break;
      case 4: echo "Preda Ben".$v."<a style='text-decoration:none;' href='http://bestiary.wikidot.com/preda-ben'>Preda Bens</a> are fast, thick-bodied bipeds with skinny necks and forearms. Their jaws are weak and they have no basic defenses; they are most Lavanians' staple prey.";break;
      case 5: echo "Helk".$v."<a style='text-decoration:none;' href='http://bestiary.wikidot.com/helk'>Helks</a> are strong, brown-furred hooved grazers with a deadly rack of sharp-tipped antlers. They can put up a fight, but individuals rarely survive attacks.";break;
      case 6: echo "Quomai".$v."HOLY PHOENIX, IT'S A <a style='text-decoration:none;' href='http://bestiary.wikidot.com/quomai'>QUOMAI</a>! GET IN THE TREE!";break;
      case 7: echo "Egg".$v."This is an abandoned <a style='text-decoration:none;' href='http://bestiary.wikidot.com/preda-ben'>Preda Ben</a> egg. It's large, leather-shelled, and edible!";break;
      case 8: echo "Healer Nut".$v."This is a rounded, paw-sized nut from the healer bush. Though it tastes horrid, it will boost your immune system to take care of all existing wounds.";break;
      case 10: echo "Black Warlord".$v."Warlords are Equitor's most prized warriors and leaders. Towering black bipeds with spikes jutting from their thick hides, they are merciless, cunning, and immensely strong.";}
    }
  }
?>