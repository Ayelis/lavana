<tr><td valign=top bgcolor=#CCCCCC><center><h2>Ranks!</h2></center>
<a href='?players'>See All Players Here</a><br><br>
<center><table border=0 cellpadding=0 cellspacing=0 width=75%>
<tr><td colspan=3><b>Travel:</b> (Players with more travel time get hungry less quickly)</td></tr>
<?php
  $result = mysql_query("select id,name,travel from chars order by travel desc, rand() limit 5") or die(mysql_error());
        while ($row = mysql_fetch_array($result))
        {
$travel=$row["travel"];
?>
<tr><td><A href=<?php echo "'?showchar=".$row["id"]."'>".$row["name"]; ?></a></td><td><?php switch (TRUE) {
case ($travel>=24000):echo "10 - Pathforger";break; 
case ($travel>=14000):echo "9 - Renowned Explorer";break;
case ($travel>=7000):echo "8 - Nomad";break;
case ($travel>=3000):echo "7 - Adventurer";break;
case ($travel>=1000):echo "6 - Drifter";break;
case ($travel>=300):echo "5 - Vagabond";break;
case ($travel>=125):echo "4 - Wanderer";break;
case ($travel>=50):echo "3 - Walker";break;
case ($travel>=20):echo "2 - Tenderfoot";break;
default:echo "1 - Homebody"; }
echo " (".$travel.")"; ?></td></tr>
<?php  } ?>
<tr><td colspan=3><hr></td></tr>
<tr><td colspan=3><b>Hunting:</b> (Players with more hunting skill have higher health)</td></tr>
<?php
  $result = mysql_query("select id,name,hunting from chars order by hunting desc, rand() limit 5") or die(mysql_error());
        while ($row = mysql_fetch_array($result))
        {
$hunting=$row["hunting"];
?>
<tr><td><A href=<?php echo "'?showchar=".$row["id"]."'>".$row["name"]; ?></a></td><td><?php switch (TRUE) {
case ($hunting>=5000):echo "10 - Shadow of Death";break;
case ($hunting>=2500):echo "9 - Superpredator";break;
case ($hunting>=1200):echo "8 - Slaughterer";break;
case ($hunting>=600):echo "7 - Killer";break;
case ($hunting>=300):echo "6 - Preybane";break;
case ($hunting>=150):echo "5 - Hunter";break;
case ($hunting>=75):echo "4 - Stalker";break;
case ($hunting>=25):echo "3 - Ambusher";break;
case ($hunting>=10):echo "2 - Greenhorn";break;
default:echo "1 - Unblooded"; }
echo " (".$hunting.")"; ?></td></tr>
<?php  } ?>
<tr><td colspan=3><hr></td></tr>
<tr><td colspan=3><b>PvP:</b> (Players with more sentients killed gain more strength)</td></tr>
<?php
  $result = mysql_query("select id,name,pvp from chars order by pvp desc, rand() limit 5") or die(mysql_error());
        while ($row = mysql_fetch_array($result))
        {
$pvp=$row["pvp"];
?>
<tr><td><A href=<?php echo "'?showchar=".$row["id"]."'>".$row["name"]; ?></a></td><td><?php switch (TRUE) {
case ($pvp>=5000):echo "10 - Champion";break;
case ($pvp>=2500):echo "9 - Hero";break;
case ($pvp>=1200):echo "8 - Gladiator";break;
case ($pvp>=600):echo "7 - Knight";break;
case ($pvp>=300):echo "6 - Warrior";break;
case ($pvp>=150):echo "5 - Fighter";break;
case ($pvp>=75):echo "4 - Skirmisher";break;
case ($pvp>=25):echo "3 - Brawler";break;
case ($pvp>=10):echo "2 - Grunt";break;
default:echo "1 - Scout"; }
echo " (".$pvp.")"; ?></td></tr>
<?php  } ?>
</td></tr><tr><td colspan=3><hr></td></tr>
</table></center>