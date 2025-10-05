<html><body>
<center><h2>Lavana Online</h2><font color=green>
<?php //-Gen-------------------------------
$conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or die(mysql_error());
mysql_select_db('accursed', $conn) or die(mysql_error());
//end of cookie cutter header section

//"NPC" prey creatures
  generate(200,1);  //1 Ben carcass: 200
  generate(3000,1);  //4 Preda ben: 3000
  generate(1200,1);  //5 Helk: 1200
  generate(400,1);  //6 Quomai: 400
//food items
  generate(400,1);  //7 Egg: 400
  generate(200,1);  //8 Nut: 200
//2,3,9 are reserved for Helk, Quomai, Ben carcass made by attacks

function generate($amount, $type){
    //Let's litter the ground...
    for($w = 1; $w <= $amount; $w += 1){
      //Select a random tile on the map
      $x=rand(1,100);
      $y=rand(1,100);

      //commit these items to the database
      $sql="insert into items (type,x,y) values(".$type.",".$x.",".$y.")";

      //uncomment the following line to make this code dangerous...
      //$result = mysql_query($sql) or die("<font color=red>No!</font>");
      echo $w."- ";
    }
}
?></font>
</center></body></html>