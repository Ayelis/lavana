<html><body>
<center><h2>Lavana Online</h2><font color=green>
<?php //-Gen-------------------------------
$conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or die(mysql_error());
mysql_select_db('accursed', $conn) or die(mysql_error());
//end of cookie cutter header section

//"NPC" competitor creatures
  /*
  str 2, 4
  hp 50, 54
      case 1: $name= "Gizir";$points=1;break;
      case 2: $name= "Peegini";$points=1;break;
      case 3: $name= "Gruton";$points=2;break;
      case 4: $name= "Sraty";$points=2;break;
      case 5: $name= "Kenina";$points=3;break;
      case 6: $name= "Fagella";$points=3;break;
      case 7: $name= "Spiralla";$points=4;break;
      case 8: $name= "Foruque";$points=4;break;
      case 9: $name= "Ajoitei";$points=5;break;
      case 10: $name= "Warlord";$points=5;break;
  */
  $acc=0;
  for($i=1;$i<=10;$i++){
    //creature strength is twice their type number
    $str=$i*2;
    //creature hp is cumulative based on strength
    $acc=$acc+$str;
    $hp=48+$acc;
    //Use inverse HP accumulator to make stronger beasts rarer
    for($w = 1; $w <= 550-($acc*5); $w += 1){
      //sprinkle randomly on the map
      $x=rand(1,100);
      $y=rand(1,100);
      //commit these critters to the database
      $sql="insert into mobs (species,str,hp,x,y) values(".$i.",".$str.",".$hp.",".$x.",".$y.")";

      //uncomment the following line to make this code dangerous...
      //$result = mysql_query($sql) or die("<font color=red>No!</font>");
      echo $w."- ";
    }
  }
?></font>
</center></body></html>