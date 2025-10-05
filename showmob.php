<?php
  $result = mysql_query("select species, str, hp from mobs where id = " . $_GET['mob']) or die(mysql_error());
  if (mysql_num_rows($result)<1)
  {
  echo "<tr><td valign=top bgcolor=#CCCCCC><center><h3>Error</h3></center>";
  echo "This character does not exist.";
  }else{
          while ($row = mysql_fetch_array($result))
          {
  echo "<tr><td valign=top bgcolor=#CCCCCC><center><h2>";
  $v="</h2></center>";
  $v.="<font style='background-color:#ff6666;'><b>Danger!</b></font> This is an intelligent creature. It will attack as soon as you enter the territory!<br />";
  $v.="<table border=0><tr><td valign=top>Strength:</td><td valign=top>".$row["str"];
  $v.="</td></tr><tr><td valign=top>HP:</td><td valign=top>".$row["hp"]."/";
            $w="</td></tr></table><b>Description:</b> <br />";
      switch($row['species']){
      case 1: echo "Gizir".$v."30";
      echo $w."Gizirs are short, squat little creatures whose torso is hollow, stretched around a circular spine in an 'O' shape. They are not inherently evil or aggressive, but they make perfect servants for more powerful creatures.";break;
      case 2: echo "Peegini".$v."34";
      echo $w."Peegini are small, scurrying little creatures with short snouts and short limbs. Their jaws are filled with serrated tusks, and their hands and feet are cloven hooves, though they stand upright.";break;
      case 3: echo "Gruton".$v."40";
      echo $w."Grutons are tall, thick-bodied creatures who stand upright, their round torsos braced by four short legs that end in hooves. They are slow and dim-witted, but still dangerous due to the rings of gnashing teeth that fill their huge mouths.";break;
      case 4: echo "Sraty".$v."48";
      echo $w."Sraties are bizarre creatures on which the eye has trouble focusing. They are small and fast, probably equipped with rudimentary weapons, but little else can be distinguished about their appearance.";break;
      case 5: echo "Kenina".$v."58";
      echo $w."Keninas were once proud tribal Lavanians; now corrupted by Equitor and serving as his mid-level troops in a bid for domination. These average-sized hunters are armored with flat, triangular spikes and use their claws, fangs, and horns with a predator's innate skill.";break;
      case 6: echo "Fagella".$v."70";
      echo $w."Fagella are globular, cumbersome creatures that move slowly. Their hairless skin is acidic to the touch and they emit eye-watering fumes; they consume prey and Lavanian alike with their gaping mouths.";break;
      case 7: echo "Spiralla".$v."84";
      echo $w."Spirallas are some of the few quadrupedal predators who have declared war on Lavana. They have large, clawed paws and strong tails tipped in a scythe-shaped 'blade' of bone.";break;
      case 8: echo "Foruque General".$v."100";
      echo $w."Foruque Generals are short-legged, tentacle-armed creatures with four eyes that see in all directions. Their flexible arms end in spiky lumps of bone, which can be wielded as accurate and crushing weapons.";break;
      case 9: echo "Ajoit&eacute;i Commander".$v."118";
      echo $w."Ajoit&eacute;i Commanders are the finest warriors that serve the Ajoit&eacute;i Prince. With four arms, all equipped with razor-sharp pincers, and gaping jaws, they are swift and deadly enemies.";break;
      case 10: echo "Black Warlord".$v."138";
      echo $w."Warlords are Equitor's most prized warriors and leaders. Towering black bipeds with spikes jutting from their thick hides, they are merciless, cunning, and immensely strong.";}
    }
    echo "<br />";
  }
?>