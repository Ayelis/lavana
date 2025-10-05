<html><head>
<title>Lavana Online!</title>
<META http-equiv="Content-Style-Type" content="text/css">
<style type=text/css>
body {margin:0px;text-align: center; font-family:Verdana;}
table {font-size:12;}
#contents {margin: 0 auto;z-index: 1;position: relative;width: 100%;}</style>
</head>
<body background=star.jpg text=black link=blue alink=blue vlink=blue>
<?php

//-Init Functions----------------------------
session_start();
$conn = mysql_connect("localhost", "ayelis", "D7i2niusiecrp9T6") or die("A:".mysql_error());
mysql_select_db('accursed', $conn) or die("B:".mysql_error());

//-Mapping Script----------------------------
echo '<center>'; //Here in the page...
echo '<table width=640 height=480 border=0 cellpadding=0 cellspacing=0 bgcolor=#0099FF background=ocean.jpg>'; //Make this table...
echo '<tr height=40><td width=20 height=40></td><td width=600 colspan=100></td><td width=20></td></tr>'; //First Row
//MAP//Row Loop
for($y = 1; $y <= 100; $y++){ //For 100 rows
  $sql="select x,type from map where y='".$y."';"; //Perform a query on each row
  $result = mysql_query($sql) or die("<br>"."O:".mysql_error()); //Get the X value and the tile type
    echo '<tr height=4><td width=20 height=4></td>'; //Start each row...
        while ($row = mysql_fetch_array($result)){ //For each row...
    echo "<td width=6 height=4 valign=top align=center bgcolor=#"; //Start each cell..
    switch ($row['type']) { //Make each terrain a different color...
  case 1: echo "FFFFCC background='grass.jpg'>";break;
  case 2: echo "99CC99 background='swamp.jpg'>";break;
  case 3: echo "FFCC99 background='sand.jpg'>";break;
  case 4: echo "CCFFCC background='forest.jpg'>";break;
  case 5: echo "66CC99 background='trees.jpg'>";break;
  case 6: echo "CCCC99 background='hill.jpg'>";break;
  case 7: echo "99CCCC background='delta.jpg'>";break;
  case 8: echo "FFFFFF background='snow.jpg'>";break;
  case 9: echo "99CCCC background='island.jpg'>"; }
    echo "</td>"; //End each cell...
  }//while
    echo '<td width=20></td></tr>'; //End each row...
}//for
echo '<tr height=40><td width=20 height=40></td><td width=600 colspan=100></td><td width=20></td></tr>'; //Last Row
echo '</table>'; //Finish the table.

?>
</center></body></html>