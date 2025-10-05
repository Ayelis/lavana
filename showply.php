<tr><td valign=top bgcolor=#CCCCCC><center><h2>Players</h2></center>

<?php
function showspecies($y){
  switch($y){
  case 1: $name= "Korat";break;
  case 2: $name= "Sub-Athia";break;
  case 3: $name= "Heifia";break;
  case 4: $name= "Trahe";break;
  case 5: $name= "Ogrepta";break;
  case 6: $name= "Nigia";break;
  case 7: $name= "Onago";break;
  case 8: $name= "Swype";break;
  case 9: $name= "Night Cat";break;
  case 10: $name= "Erauq";break;
  case 11: $name= "Nila";break;
  case 12: $name= "Olashi";break;
  case 13: $name= "Sky Cat";break;
  case 14: $name= "Nickimiss";break;
  case 15: $name= "Vofaye";break;
  case 16: $name= "Ksracm";break;
  case 17: $name= "Eshay";break;
  case 18: $name= "Tlaemae";break;
  case 19: $name= "Shugaray";break;
  case 20: $name= "Ela";break;
  default: $name= "<i>undisclosed</i>";}
return $name;
}
$sql="select id,name from chars where travel > 0 order by id desc limit 3";
$result = mysql_query($sql) or die("Error!");
echo "<b>Newest Players!</b>: ";
while ($row = mysql_fetch_array($result)){
  $x++;
  if($x!=1) echo ", ";
  echo "<a href=?showchar=".$row['id'].">".$row['name']."</a>";
}
$sql="select * from chars where travel >= 0 order by last desc, name";
$result = mysql_query($sql) or die("Error!");
echo "<br><br><b>All Players</b>: (<img src='stato.png' border=0 align='absmiddle' title='Offline'> if offline for a day)";$x=0;
echo "<table>";
  echo "<tr><td></td><td><b>Player</b></td><td><b>Last Online</b></td><td><b>Species</b></td></tr>";
while ($row = mysql_fetch_array($result)){
  $x++;
  echo "<tr><td>";

  if(time()-strtotime($row["last"])>24*60*60)
  echo "<img src='stato.png' border=0 align='absmiddle' title='Offline'>";
  else if($row["ko"]==1)
  echo "<img src='statk.png' border=0 align='absmiddle' title='Unconscious'>";
  else if($row["hp"]>($row["hpm"]*.8)) //80% of health
  echo "<img src='stath.png' border=0 align='absmiddle' title='Healthy'>";
  else
  echo "<img src='statu.png' border=0 align='absmiddle' title='Wounded'>";

  echo "</td><td><a href=?showchar=".$row['id'].">".$row['name']."</a></td><td>";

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
case ($seen<60*60*24*7*4):
  $valuez=round($seen/604800);
  $timez="week";
  break;
case ($seen<60*60*24*334):
  $valuez=round($seen/2628000);
  $timez="month";
  break;
default:
  $valuez=round($seen/31536000);
  $timez="year";
  break;
}
  if($valuez==1){
    echo $valuez." ".$timez." ago.";
  }else{
    echo $valuez." ".$timez."s ago.";
  }
  echo "</td><td>".showspecies($row['species'])."</td></tr>";
}
  if($x>1) $plur="s";
  echo "</table><br>".$x." player".$plur." in total!";

$sql="select count(species) as totals, species from chars group by species order by totals Desc;";
$result = mysql_query($sql) or die("Error!");
echo "<br><br><b>Percentage by Species</b>:";
while ($row = mysql_fetch_array($result)){
  if($row['species']>0){
    echo "<br>". (floor($row['totals']*100/$x)) ."% - ";
    echo showspecies($row['species']);
  }
}
?>