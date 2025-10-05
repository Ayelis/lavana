<?php
  if($_SESSION['Lid']==$showchar && isset($_POST['changename'])){
    $result = mysql_query("update chars set name='".$_POST['changename']."' where name!='".$_POST['changename']."' and id = " . $showchar) or die(mysql_error());
    if(mysql_affected_rows()>0)
      echo "<tr><td valign=top bgcolor=#CCCCCC><font color=green>Name updated to ".$_POST['changename']."!</font></td></tr>";
  }
  $result = mysql_query("select * from chars where id = " . $showchar) or die(mysql_error());
  if (mysql_num_rows($result)<1)
  {
  echo "<tr><td valign=top bgcolor=#CCCCCC><center><h3>Error</h3></center>";
  echo "This character does not exist.";
  }else{
        while ($row = mysql_fetch_array($result))
        {
?>
<tr><td valign=top bgcolor=#CCCCCC><center><h2><?php

  if($row["nopvp"]==1)
  echo "<img src='stato.png' border=0 align='absmiddle' title='Offline'>";

echo $row["name"]; ?></h2>
<table border=0 cellpadding=0 cellspacing=0 width=50%>
<tr><td colspan=2><b>Stats:</b></td></tr>
<tr><td>Strength:</td><td><?php echo $row["str"]; ?></td></tr>
<tr><td>HP:</td><td><?php

  if($row["ko"]==1)
  echo "<img src='statk.png' border=0 align='absmiddle' title='Unconscious'>";
  else if($row["hp"]>($row["hpm"]*.8)) //80% of health
  echo "<img src='stath.png' border=0 align='absmiddle' title='Healthy'>";
  else
  echo "<img src='statu.png' border=0 align='absmiddle' title='Wounded'>";

echo $row["hp"]."/".$row["hpm"]; ?></td></tr>
<tr><td>Hunger:</td><td><?php echo $row["fp"]."/".$row["fpm"]; ?></td></tr>
<tr><td>Location:</td><td>(<?php echo $row["x"].".".$row["y"]; ?>)</td></tr>
<tr><td>Closest Heal:</td><td>
  <?php
          $sql2="SELECT i.x, i.y, FLOOR(SQRT(POW(abs( c.x - i.x ),2) + POW(abs( c.y - i.y ),2))) AS distance FROM items i, chars c WHERE c.name = '".$row['name']."' AND i.type=8 ORDER BY distance ASC LIMIT 1";
$result2=mysql_query($sql2);
          while($row2=mysql_fetch_array($result2)){
            if($row2['distance']!=1) $plur="s"; else $plur="";
            echo "(".$row2['x'].".".$row2['y'].") ".$row2['distance']." field".$plur." away.";
          }
          ?>
</td></tr>
<tr><td>Last seen:</td><td><?php

$seen=time()-strtotime($row["last"]);
switch(true){
case ($seen<60):
  $valuez=$seen;
  $timez="second";
  break;
case ($seen<60*60):
  $valuez=round($seen/60);
  $timez="minute";
  break;
case ($seen<60*60*24):
  $valuez=round($seen/3600);
  $timez="hour";
  break;
case ($seen<60*60*24*7):
  $valuez=round($seen/86400);
  $timez="day";
  break;
case ($seen<60*60*24*7*52):
  $valuez=round($seen/604800);
  $timez="week";
  break;
default:
  $valuez=round($seen/31449600);
  $timez="year";
  break;
}
  if($valuez==1){
    echo $valuez." ".$timez." ago.";
  }else{
    echo $valuez." ".$timez."s ago.";
  }

?></td></tr>
<tr><td colspan=2><hr></td></tr>
<tr><td colspan=2><b><a href="?ranks">Ranks</a>:</b> <?php $travel=$row["travel"]; $hunting=$row["hunting"]; $pvp=$row["pvp"]; ?></td></tr>

<tr><td>Steps Taken:</td><td><?php echo $travel; ?></td></tr>
<tr><td>Travel Rank:</td><td><?php switch (TRUE) {
case ($travel>=24000):echo "10 - Pathforger";break; 
case ($travel>=14000):echo "9 - Renowned Explorer(Until 24000)";break;
case ($travel>=7000):echo "8 - Nomad(Until 14000)";break;
case ($travel>=3000):echo "7 - Adventurer(Until 7000)";break;
case ($travel>=1000):echo "6 - Drifter(Until 3000)";break;
case ($travel>=300):echo "5 - Vagabond(Until 1000)";break;
case ($travel>=125):echo "4 - Wanderer(Until 300)";break;
case ($travel>=50):echo "3 - Walker(Until 125)";break;
case ($travel>=20):echo "2 - Tenderfoot(Until 50)";break;
default:echo "1 - Homebody(Until 20)"; } ?></td></tr>

<tr><td>Prey Score:</td><td><?php echo $hunting; ?></td></tr>
<tr><td>Hunting Rank:</td><td><?php switch (TRUE) {
case ($hunting>=5000):echo "10 - Shadow of Death";break;
case ($hunting>=2500):echo "9 - Superpredator(Until 5000)";break;
case ($hunting>=1200):echo "8 - Slaughterer(Until 2500)";break;
case ($hunting>=600):echo "7 - Killer(Until 1200)";break;
case ($hunting>=300):echo "6 - Preybane(Until 600)";break;
case ($hunting>=150):echo "5 - Hunter(Until 300)";break;
case ($hunting>=75):echo "4 - Stalker(Until 150)";break;
case ($hunting>=25):echo "3 - Ambusher(Until 75)";break;
case ($hunting>=10):echo "2 - Greenhorn(Until 25)";break;
default:echo "1 - Unblooded(Until 10)"; } ?></td></tr>

<tr><td>Battle Score:</td><td><?php echo $pvp; ?></td></tr>
<tr><td>PVP Rank:</td><td><?php switch (TRUE) {
case ($pvp>=5000):echo "10 - Champion";break;
case ($pvp>=2500):echo "9 - Hero(Until 5000)";break;
case ($pvp>=1200):echo "8 - Gladiator(Until 2500)";break;
case ($pvp>=600):echo "7 - Knight(Until 1200)";break;
case ($pvp>=300):echo "6 - Warrior(Until 600)";break;
case ($pvp>=150):echo "5 - Fighter(Until 300)";break;
case ($pvp>=75):echo "4 - Skirmisher(Until 150)";break;
case ($pvp>=25):echo "3 - Brawler(Until 75)";break;
case ($pvp>=10):echo "2 - Grunt(Until 25)";break;
default:echo "1 - Scout(Until 10)"; }
echo '</td></tr><tr><td colspan=2><hr></td></tr></table></center>';

echo "<b>Species:</b> ";
switch ($row["species"]){
case 2:echo "Sub-Athia<br>Description:  S'Athias are clean-limbed, muscular creatures with long, smooth faces and rows of sharp teeth. Tall and proud, they often have a sharp tip on their long tails and heavy claws on their paws and talons; they make formidable fighters.";break;
case 3:echo "Heifia<br>Description:  Maned Heifias are a pack-oriented, male-dominant species, heavily-built and enduring. Canine in body with a full, thick mane around their necks, they prefer strength over speed and teeth over claws.";break;
case 4:echo "Trahe<br>Description:  Trahes are huge, grey-furred hunters with wide muzzles and broad paws. Standing over twenty feet high, these well-built predators are a menace to both smaller and larger enemies.";break;
case 5:echo "Ogrepta<br>Description:  Ogreptas are one of the very few water-loving Lavanians. Greyed indigo in fur color, they are sleek and long-bodied with lengthy tails and streamlined faces-- and claws, teeth, and a tailblade with which to defend themselves.";break;
case 6:echo "Nigia<br>Description:  Nigias are, undoubtedly, some of Lavana's noblest creatures. Ebony in fur and yellow-eyed, these clawed, leonine predators have silky manes and sculpted muzzles.";break;
case 7:echo "Onago<br>Description:  The infamous Onagos are both feared and revered throughout Lavana's populace as capable of great wisdom or great malice. They are hot-blooded serpents of incredible length, and their draconic heads are often adorned with horns or spines.";break;
case 8:echo "Swype<br>Description:  Swypes are small, willowy, and long-legged creatures with streamlined faces and small, clawed paws. Often overlooked for their frail appearance, these silver-furred runners are capable of great exertions and ferocity when pressed.";break;
case 9:echo "Night Cat<br>Description:  Night Cats are the eldest race of Lavanians, but also one of the most plain. Small at three feet high, they are dark-furred felines with elongated, clawed toes on their forepaws that resemble four-fingered hands.";break;
case 10:echo "Erauq<br>Description:  One of the oldest creatures in the world, Erauqs are high-strung, extremely aggressive winged canines. Able to control energy by storing it within the single blade-shaped horn that extends from their skull, these compact predators are volatile and dangerous.";break;
case 11:echo "Nila<br>Description:  The oldest bipedal race of Lavana, these tribal humanoids have vaguely feline features, short and thick tails, and clawed digits. They often use rudimentary spears or knives, as well as their small fangs, in battle.";break;
case 12:echo "Olashi<br>Description:  A bipedal race that split off from the quadrupedal Sky Cats, Olashi are omnivorous, pale-furred humanoids. Feathered wings fold neatly to their backs and three long fangs protrude from their feline muzzles; they are often archers and tend to be rivals of the Nila.";break;
case 13:echo "Sky Cat<br>Description:  Sky Cats are large, winged felines with soft, hollow fur; this fur is able to take on any color the creature chooses, even complex patterns and combinations. Though fragile, since they are built to ride the winds, they have sharp claws and fangs to use in battle and the hunt.";break;
case 14:echo "Nickimiss<br>Description:  Nickimisses are tall, strange, gangly creatures whose legs have more joints than is normal for most Lavanians. Long in the tooth and possessing a blade of sharpened bone at their tailtip, these teal-skinned wanderers are eccentric but often surprisingly effective fighters.";break;
case 15:echo "Vofaye<br>Description:  Vofayes are lean, sleek canines whose long legs and compact body make them excellent runners. With sharp claws, fangs, and a curving tailblade, these colorful nomads make swift and fierce hunters.";break;
case 16:echo "Ksracm<br>Description:  Ksracms are thick, bulky canines with broad and wrinkled muzzles. Blunt-toothed and -clawed, they use crushing force to fight and innate endurance to outlast their enemies.";break;
case 17:echo "Eshay<br>Description:  Small and light, these feathered mammals are swift, sharp-taloned, and intelligent. Eshays are not terribly strong, but their agility and dexterity often make up for their lack of physical might.";break;
case 18:echo "Tlaemae<br>Description:  Brown-furred, arboreal Tlaemaes are one of the smaller beasts of Lavana, standing at just under three feet; they have clawed opposable digits at each elbow and heel to help them better maneuver in the canopy. With small teeth and claws, they do not initially seem dangerous, but they often catch overconfident enemies by surprise through virtue of their 'harmless' appearance.";break;
case 19:echo "Shugaray<br>Description:  Cinnamon-furred felines, Shugarays are large and loose-skinned with a glossy pelt. Average in most areas, they are enduring runners who use their heavy claws and sharp teeth in battle.";break;
case 20:echo "Ela<br>Description:  Golden-furred hunters of the savannahs, Elas are well-sculpted beasts with long, muscular limbs and proud muzzles. The huge, sickle-shaped claws tipping their broad paws are their weapon of choice, but their tailblade and fangs are not to be dismissed lightly.";break;
default:echo "Korat<br>Description:  Korats are one of the most populous predators on Lavana, despite their average size. Equipped with powerful jaws, long claws, and a scythe-shaped protrusion of bone tipping their strong tails, these swift and agile beasts are skilled warriors."; }
echo "<center>";
          if($_SESSION['Lid']==$row['id']){
            echo "<form method=post><input type=text name=changename value='".$row['name']."'><input type=submit value='Change Name'></form>";
          }
        }
}
?>