<html><body>
<center><h2>Lavana Online</h2>
<?php //-Gen-------------------------------
session_start();
$conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or die(mysql_error());
mysql_select_db('accursed', $conn) or die(mysql_error());
//end of cookie cutter header section

//For all of 10,000 map tiles
for($y = 1; $y <= 100; $y += 1){
  for($x = 1; $x <= 100; $x += 1){
    //let's generate some randomness to assign terrain types
    $z=rand(1,5);
    switch($z){

        //40% possibility of grasslands
        case 1:
        case 2: $z=1;break; //Savannah

        //20% possibility of hills
        case 3: $z=6;break; //Mountain

        //40% possibility of something else
        default:
            //Let's generate some randomness to figure out what that is
            $w=rand(1,8);
            switch($w){

            //5% change of swampland
            case 1: $z=2;break; //Swamp

            //10% chance of desert wasteland
            case 2:
            case 3: $z=3;break; //Desert

            //25% chance of trees
            default: $z=4; //Forest
            }
    }
    //commit these tiles to the database
    $sql="insert into map (x,y,type) values(".$x.",".$y.",".$z.")";

    //uncomment the following line to make this code dangerous...
    //$result = mysql_query($sql) or die("<font color=red>No!</font>");
    echo "<font color=green>".$x."</font>";
    echo "<font color=blue>".$y."</font>-";
  }
  echo "<br>";
}
?>
</center></body></html>