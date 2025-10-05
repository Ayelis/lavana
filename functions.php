<?php
  function Clean($name){
    $name=ereg_replace("[^[:alpha:]]","",trim($name));
    return $name;
  }
  
  //Make sure names are alphabetic, non-numeric, and capitalized
  function cleanname($name){
    $name=ereg_replace("[^[:alpha:]]","",trim($name));
    return ucwords(strtolower($name));
  }
  
  //Mailcheck
  function mailcheck($mail){
    return eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", trim(strip_tags(strtolower($mail))));
  }
  
  //Return coordinates of a walkable tile at random (tile types 1-9)
  function findtile(){
    $sql="select x,y from map where type>0 and type<10 order by rand() limit 1";
    $result = mysql_query($sql) or die("FT1:".mysql_error());
    while ($row = mysql_fetch_array($result))
    {
      return array($row['x'],$row['y']);
    }
  }
  
  //Return coordinates of a nearby walkable tile
  function fleetile($x,$y){
    //within one square of the given position
    $lox=$x-1;$loy=$y-1;$hix=$x+1;$hiy=$y+1;
    //pick a random walkable tile (type 1-9)
    $sql="select x,y from map where ";
    $sql.="x between ".$lox." and ".$hix." and ";
    $sql.="y between ".$loy." and ".$hiy." and ";
    $sql.="(x!=".$x." or y!=".$y.") and ";
    $sql.="type>0 and type<10 order by rand() limit 1";
    $result = mysql_query($sql) or die("FT2:".mysql_error());
    while ($row = mysql_fetch_array($result))
    {
      return array($row['x'],$row['y']);
    }
  }

?>