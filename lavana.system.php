<?php
  //===========================================
  //[system]Map and battle functions, in order of importance
  
  //-Do Calculations and Map-------------------
  
  //WARNING: This page has not been optimized for security
  //Bookmark any page while logged in (such as the 'eat something' results, or the 'get item' results
  //then log out, and return to the bookmark. You receive an error message.
  //The text is black on black, however.
  
  //Action Section Desu!
  //Edit Terrains!
  if($_SESSION['Lid']<5){ //Administrators? (User ID is 1 or 2, the first two users are the admins. Hard coded.)
    //Admins want to edit the terrain?
    if($_POST['editterrain']){
      //Admins deleted the terrain
      if($_POST['newterrain']==0){
        $sql="delete from map where x=".$_SESSION['Lx']." and y=".$_SESSION['Ly'];
        $result = mysql_query($sql) or die("Ed:".mysql_error());
      }else{
        //Admins chose a proper terrain
        //Do we have a terrain in this tile yet?
        $sql="select * from map where x=".$_SESSION['Lx']." and y=".$_SESSION['Ly'];
        $result = mysql_query($sql) or die("Ed:".mysql_error());
        if (mysql_num_rows($result)<1){
          //We don't!
          //Make one
          $sql="insert into map (type,x,y) values (";
          $sql.=$_POST['newterrain'].", ".$_SESSION['Lx'].", ".$_SESSION['Ly'].")";
          $result = mysql_query($sql) or die("Ed:".mysql_error());
        }else{
          //We do!
          //Update it instead
          $sql="update map set type='".$_POST['newterrain'];
          $sql.="' where x=".$_SESSION['Lx']." and y=".$_SESSION['Ly'];
          $result = mysql_query($sql) or die("Ed:".mysql_error());
        }
      }
      $_SESSION['Lfp']=0;
    }
  }
  // AutoHeal! --------------------------------
  //Heal every...
  $minutes=2;
  //Do Timing!
  $diff=(time()-$_SESSION['Llast'])+$_SESSION['secs'];
  //echo "<font color=white>".$diff."</font>"; //Timing Debug Check Cause Damn!
  //This section was a pain. x_x
  while ($diff>$minutes*60){
    $diff=$diff-$minutes*60;
    $_SESSION['Lhp']=$_SESSION['Lhp']+$minutes;
  } //sorta
  $_SESSION['secs']=$diff;
  $_SESSION['Llast']=time();
  //And good riddance!
  
  // Travel -----------------------------------
  //Player is moving
  if($_GET['x']!=0||$_GET['y']!=0){
    //Update session coordinates
    $x=$_SESSION['Lx'];$y=$_SESSION['Ly'];
    if($_GET['x']>0)$x=$_SESSION['Lx']+1;
    if($_GET['x']<0)$x=$_SESSION['Lx']-1;
    if($_GET['y']>0)$y=$_SESSION['Ly']+1;
    if($_GET['y']<0)$y=$_SESSION['Ly']-1;
    //Get new terrain type
    $sqlterrain="select type from map where x=".$x." and y=".$y;
    $result = mysql_query($sqlterrain) or die("<br>"."TX1:".mysql_error());
    while ($tern = mysql_fetch_array($result)){
      //Figure out terrain buffs/debuffs
      switch($tern['type']){
        case 3: case 8: case 6: //Deserts, Mountains, Jungles
          $_SESSION['Ltravel']=$_SESSION['Ltravel']+2; //Double fatigue
          $_SESSION['Lfp']=$_SESSION['Lfp']+2; //Double hunger
          break; //Don't fall through here, this is all these terrains get
          
        case 2:  $_SESSION['Lhp']=$_SESSION['Lhp']-1; //Swamps are poisonous
          
        default: //Swamps fall through to these lines
          $_SESSION['Ltravel']=$_SESSION['Ltravel']+1; //Regular fatigue
          $_SESSION['Lfp']=$_SESSION['Lfp']+1; //Regular hunger
                          }
    }
    //Flush out Predas
    $sqlterrain="select id, type, count(id) as num from items i where i.x=".$x." and i.y=".$y." and (select count(*) from mobs WHERE x=".$x." and y=".$y.") = 0";
    $result = mysql_query($sqlterrain) or die("<br>"."PB1:".mysql_error());
    while ($preda = mysql_fetch_array($result)){
      if($preda['num']==1 && $preda['type']==4){
        list($px, $py) = fleetile($x, $y);
        $flight="update items set x=".$px.", y=".$py." where id=".$preda['id'];
        $result2 = mysql_query($flight);
        if($py<$y) $dirword="north";
        if($py>$y) $dirword="south";
        if($px<$x) $dirword.="west";
        if($px>$x) $dirword.="east";
        $_SESSION['errmsg']= "A lone Preda Ben flees ".$dirword."!";
      }
    }
    //Hard coded hunger point maximums, determined by travel level
    $oldfpm=$_SESSION['Lfpm'];
    switch(TRUE){
      case ($_SESSION['Ltravel']>=24000):  $_SESSION['Lfpm']=158;break;
      case ($_SESSION['Ltravel']>=14000):  $_SESSION['Lfpm']=138;break;
      case ($_SESSION['Ltravel']>=7000):  $_SESSION['Lfpm']=120;break;
      case ($_SESSION['Ltravel']>=3000):  $_SESSION['Lfpm']=104;break;
      case ($_SESSION['Ltravel']>=1000):  $_SESSION['Lfpm']=90;break;
      case ($_SESSION['Ltravel']>=300):  $_SESSION['Lfpm']=78;break;
      case ($_SESSION['Ltravel']>=125):  $_SESSION['Lfpm']=68;break;
      case ($_SESSION['Ltravel']>=50):  $_SESSION['Lfpm']=60;break;
      case ($_SESSION['Ltravel']>=20):  $_SESSION['Lfpm']=54;
               }
    
    //Warning messages regarding hunger
    if($oldfpm!=$_SESSION['Lfpm']){
      if($oldfpm<$_SESSION['Lfpm']){
        $_SESSION['errmsg']= "You feel less hungry!";
      }else{
        $_SESSION['errmsg']= "You feel hungrier!";
      }
    }
    
  }else if($_GET['atk']){
    //Player is attacking an NPC/mob
    //[basic mobs are contained in items database, since you can drag their carcasses]
    $result = mysql_query("select * from items where id = " . $_GET['atk']) or die("a:".mysql_error());
    if (mysql_num_rows($result)<1){
      //This target no longer exists
      $_SESSION['errmsg']= "<font color=red>You can't attack that!</font>";
    }else{
      while ($row = mysql_fetch_array($result)){
        //Is the target still there?
        if($row['x']==$_SESSION['Lx']&&$row['y']==$_SESSION['Ly']){
          $hunting=0;
          //What are we hunting?
          switch($row['type']){
              
            case 4://4Preda Bens - 1600 total on map - instakill, gen carcass 9, heals 5 hunger points
              $_SESSION['Lfp']=$_SESSION['Lfp']+1;
              list($x, $y) = findtile();
              $sql="insert into items (type,x,y) values (9,".$row['x'].",".$row['y'].");";
              $result = mysql_query($sql) or die("Qc:".mysql_error());
              $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
              $result = mysql_query($sql) or die("Pt:".mysql_error());
              $hunting++;
              $_SESSION['msg']= "<font color=green>You have killed the Preda Ben!</font>";
              break;
              
            case 5://5Helk, gen carcass 2
              $_SESSION['Lfp']=$_SESSION['Lfp']+1;
              $w=rand(1,4);
              switch($w){//Fight Back!
                case 1:
                  $v=rand(1,10);
                  if($_SESSION['Lhp']-$v<1){//Fight Back!
                    $_SESSION['msg']= "<font color=red>The Helk gores you and flees!</font>";
                    $_SESSION['msg'].= "<br><font color=red>You are knocked out!</font>";
                    list($x, $y) = fleetile($row['x'],$row['y']);//Flee!
                    $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
                    $result = mysql_query($sql) or die("Ht1:".mysql_error());
                  }
                  $_SESSION['Lhp']=$_SESSION['Lhp']-$v;//-1d10 hp
                       }//end switch
              if($_SESSION['Lhp']<1) break;
              list($x, $y) = findtile();
              $sql="insert into items (type,x,y) values (2,".$row['x'].",".$row['y'].");";
              $result = mysql_query($sql) or die("Hc:".mysql_error());
              $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
              $result = mysql_query($sql) or die("Ht2:".mysql_error());
              $hunting++;
              $_SESSION['msg']= "<font color=green>You have killed the Helk!</font>";
              if($v) $_SESSION['msg'].= "<br><font color=red>You took ".$v." damage!</font>";
              break;
              
            case 6://6Quomai - 600 -5d10 hp, flee if (hp/2)<5d10, gen carcass 3
              $_SESSION['Lfp']=$_SESSION['Lfp']+1;
              $v=rand(5,50);
              switch(true){//Fight Back!
                case (floor($_SESSION['Lhpm']/2)<$v):
                  $_SESSION['msg']= "<font color=red>The Quomai tramples you and flees!</font>";
                  $_SESSION['msg'].= "<br><font color=red>You took ".$v." damage!</font>";
                  list($x, $y) = fleetile($row['x'],$row['y']);//Flee!
                  $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
                  $result = mysql_query($sql) or die("Qt1:".mysql_error());
                  break;
                case ($_SESSION['Lhp']-$v<1):
                  $_SESSION['msg']= "<font color=red>The Quomai crushes you to the ground and flees!</font>";
                  $_SESSION['msg'].= "<br><font color=red>You fall unconscious!</font>";
                  list($x, $y) = fleetile($row['x'],$row['y']);//Flee!
                  $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
                  $result = mysql_query($sql) or die("Qt2:".mysql_error());
                  break;
                default:
                  list($x, $y) = findtile();
                  $sql="insert into items (type,x,y) values (3,".$row['x'].",".$row['y'].");";
                  $result = mysql_query($sql) or die("Qc:".mysql_error());
                  $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
                  $result = mysql_query($sql) or die("Qt3:".mysql_error());
                  $_SESSION['msg']= "<font color=green>You have killed the Quomai!</font>";
                  $_SESSION['msg'].= "<br><font color=red>You took ".$v." damage!</font>";
                  $hunting++;$hunting++;
                         }
              $_SESSION['Lhp']=$_SESSION['Lhp']-$v;
              break;
            default: $_SESSION['errmsg']= "<font color=red>You can't attack that!</font>";
                             }//switch
          if($hunting){
            while($hunting>0){ //For each point
              //Increment your hunting score
              $_SESSION['Lhunting']++;
              $hunting--;
              //Your hunting points determine your level, and thus, your max HP
              $oldhpm=$_SESSION['Lhpm'];
              switch($_SESSION['Lhunting']){
                case 10:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+4;break;
                case 25:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+6;break;
                case 75:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+8;break;
                case 150:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+10;break;
                case 300:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+12;break;
                case 600:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+14;break;
                case 1200:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+16;break;
                case 2500:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+18;break;
                case 5000:  $_SESSION['Lhpm']=$_SESSION['Lhpm']+20;
                                          }
              
              //Display warnings about HP changes
              if($oldhpm!=$_SESSION['Lhpm']){
                if($oldhpm<$_SESSION['Lhpm']){
                  $_SESSION['errmsg']= "You feel healthier!";
                }else{
                  $_SESSION['errmsg']= "You feel less healthy!";
                }
              }
            } //while hunting
          }else{
            $_SESSION['errmsg']= "<font color=red>That's nowhere near you!</font>";
          }//if hunting
          
        }//if row
      }//while row
    }//if result
  }else if($_GET['bite']){
    $result = mysql_query("select * from items where id = " . $_GET['bite']) or die("E:".mysql_error());
    if (mysql_num_rows($result)<1){
      $_SESSION['errmsg']= "<font color=red>You can't eat that!</font>";
    }else{
      while ($row = mysql_fetch_array($result)){
        if($row['x']==0&&$row['y']==0){
          switch($row['type']){
            case 8://Healer Nut
              $_SESSION['Litem']=0;
              $_SESSION['Linv']=0;
              $_SESSION['Lhp']=$_SESSION['Lhpm'];
              list($x, $y) = findtile();
              $result = mysql_query("update items set x=".$x.", y=".$y." where id = " . $row['id']) or die("J:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Healer nut.<br>Your health has regenerated!</font>";
              break;
            default: $_SESSION['errmsg']="<font color=red>You can't eat that!</font>";
                             }//switch
        }else{
          $_SESSION['errmsg']="<font color=red>That's nowhere near you!</font>";
        }//if
      }//while
    }//if
  }else if($_GET['eat']){
    $result = mysql_query("select * from items where id = " . $_GET['eat']) or die("E:".mysql_error());
    if (mysql_num_rows($result)<1){
      $_SESSION['errmsg']= "<font color=red>You can't eat that!</font>";
    }else{
      while ($row = mysql_fetch_array($result)){
        if($row['x']==$_SESSION['Lx']&&$row['y']==$_SESSION['Ly']){
          switch($row['type']){
            case 1://Random PredaBen Carcasses (because there were not enough littered about already, they get their own item type)
              $_SESSION['Lfp']=$_SESSION['Lfp']-5;
              list($x, $y) = findtile();
              $sql="update items set x=".$x.", y=".$y." where id = " . $row['id'];
              $result = mysql_query($sql) or die("F:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Ben carcass.</font>";
              $_SESSION['msg'].= "<br>Your hunger has decreased some.";
              break;
            case 2://Carcass Helk (caused by kills)
              $_SESSION['Lfp']=$_SESSION['Lfp']-10;
              $result = mysql_query("delete from items where id = " . $row['id']) or die("H:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Helk carcass.</font>";
              $_SESSION['msg'].= "<br>Your hunger has decreased a lot.";
              break;
            case 3://Carcass Quomai (caused by kills)
              $_SESSION['Lfp']=$_SESSION['Lfp']-20;
              $result = mysql_query("delete from items where id = " . $row['id']) or die("Q:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Quomai carcass.</font>";
              $_SESSION['msg'].= "<br>You are not that hungry anymore!</font>";
              break;
            case 7://Egg (Aww, they're breeding!)
              $_SESSION['Lfp']=$_SESSION['Lfp']-2;
              list($x, $y) = findtile();
              $result = mysql_query("update items set x=".$x.", y=".$y." where id = " . $row['id']) or die("I:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Ben egg.</font><br>Your hunger has decreased a bit.";
              break;
            case 8://Healer Nut (these fall from white-mage trees or something)
              $_SESSION['Lhp']=$_SESSION['Lhpm'];
              list($x, $y) = findtile();
              $result = mysql_query("update items set x=".$x.", y=".$y." where id = " . $row['id']) or die("J:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Healer nut.<br>Your health has regenerated!</font>";
              break;
            case 9://Carcass PredaBen (caused by kills)
              $_SESSION['Lfp']=$_SESSION['Lfp']-5;
              $result = mysql_query("delete from items where id = " . $row['id']) or die("K:".mysql_error());
              $_SESSION['msg']= "<font color=green>You have eaten the Ben carcass.</font>";
              $_SESSION['msg'].= "<br>Your hunger has decreased some.";
              break;
            default: $_SESSION['errmsg']="<font color=red>You can't eat that!</font>";
                             }//switch
        }else{
          
          $_SESSION['errmsg']="<font color=red>That's nowhere near you!</font>";
        }//if
      }//while
    }//if
    //The player is picking up or dragging an item
  }else if($_GET['get']||$_GET['drag']){
    $drag=$_GET['get']+$_GET['drag'];
    //Your mouth is full
    if ($_SESSION['Litem']){
      $_SESSION['errmsg']= "<font color=red>You're already holding a ";
      //There are only two things you can grab. Might as well spice up the flavor text.
      switch($_SESSION['Litem']){
        case 8://Carcass
          $_SESSION['errmsg'].="Healer Nut";break;
        default:
          $_SESSION['errmsg'].="Carcass";
                               }
      $_SESSION['errmsg'].= "!</font>";
    }else{
      //Start dragging it. This costs a hunger point.
      $_SESSION['Lfp']=$_SESSION['Lfp']+1;
      $result = mysql_query("select * from items where id = " . $drag) or die("Get:".mysql_error());
      if (mysql_num_rows($result)<1){
        $_SESSION['errmsg']= "<font color=red>You can't get that!</font>";
      }else{
        while ($row = mysql_fetch_array($result)){
          if($row['x']==$_SESSION['Lx']&&$row['y']==$_SESSION['Ly']){
            switch($row['type']){ //necessary for non-item distinction
              case 1://Carcass
                $_SESSION['Litem']=1;
                $_SESSION['msg']= "You are now dragging the Ben Carcass.";
                break;
              case 2://Carcass
                $_SESSION['Litem']=2;
                $_SESSION['msg']= "You are now dragging the Helk Carcass.";
                break;
              case 3://Carcass
                $_SESSION['Litem']=3;
                $_SESSION['msg']= "You are now dragging the Quomai Carcass.";
                break;
              case 9://Carcass
                $_SESSION['Litem']=9;
                $_SESSION['msg']= "You are now dragging the Ben Carcass.";
                break;
              case 8://HealerNut
                $_SESSION['Litem']=8;
                $_SESSION['msg']= "You've picked up the Healer Nut.";
                break;
              default: $_SESSION['errmsg']="<font color=red>You can't get that!</font>";
                               }//switch
            if($_SESSION['Litem']){
              $_SESSION['Linv']=$drag;
              $result = mysql_query("update items set x=0,y=0 where id = " . $drag) or die("Get:".mysql_error());
            }
          }else{
            $_SESSION['errmsg']="<font color=red>That's nowhere near you!</font>";
          }//if
        }//while
      }//if
    }
  }else if($_GET['heal']){
    //Using a healer nut on someone
    $sql="select id,name,x,y,hpm from chars where id = " . $_GET['heal'];
    //Are they near us?
    $result = mysql_query($sql) or die("H1:".mysql_error());
    while ($row = mysql_fetch_array($result)){
      if($row['x']==$_SESSION['Lx']&&$row['y']==$_SESSION['Ly']){
        //Do we even have a healer nut?
        if($_SESSION['Litem']==8){
          //This costs hunger
          $_SESSION['Lfp']=$_SESSION['Lfp']+1;
          //Revive and restore health
          $sql="update chars set ko=0,hp=hpm where id=" . $row['id'];
          $result = mysql_query($sql) or die("H2:".mysql_error());
          //Respawn a healer nut
          list($x, $y) = findtile();
          $sql="update items set x=".$x.",y=".$y." where id = " . $_SESSION['Linv'];
          $result = mysql_query($sql) or die("H3:".mysql_error());
          //The nut has been eaten. Display accordingly.
          $_SESSION['Litem']=0;
          $_SESSION['Linv']=0;
          $_SESSION['msg']= "<font color=green>You have healed ".$row['name']."!</font>";
        }else{
          $_SESSION['errmsg']="<font color=red>You have nothing to heal with!</font>";
        }
      }else{
        $_SESSION['errmsg']="<font color=red>They're nowhere near you!</font>";
      }
    }
  }else if($_GET['drop']){
    //Dropping stuff
    if($_SESSION['Litem']>0){
      if($_SESSION['Litem']==8)
        $_SESSION['msg']= "You have dropped the Healer Nut.";
      else
        $_SESSION['msg']= "You have dropped the Carcass.";
      $_SESSION['Litem']=0;
      $_SESSION['Linv']=0;
      $sql="update items set x=".$_SESSION['Lx'].",y=".$_SESSION['Ly']." where id = " . $_GET['drop'];
      $result = mysql_query($sql) or die("Get:".mysql_error());
    }
  }
  
  //Do Movements!
  if($_GET['x']||$_GET['y']){
    //Where do we want to go today?
    $x=$_SESSION['Lx'];$y=$_SESSION['Ly'];
    if($_GET['x']>0)$x=$_SESSION['Lx']+1;
    if($_GET['x']<0)$x=$_SESSION['Lx']-1;
    if($_GET['y']>0)$y=$_SESSION['Ly']+1;
    if($_GET['y']<0)$y=$_SESSION['Ly']-1;
    //Test the waters first
    $sql="select type from map where y=".$y." and x=".$x.";";
    $result = mysql_query($sql) or die("M:".mysql_error());
    if(mysql_num_rows($result)>0 || $_SESSION['Lid']<3){
      //If it's walkable, or you're an admin, go there!
      $sql="update chars set y=".$y.", x=".$x." where id = ".$_SESSION['Lid'].";";
      $result = mysql_query($sql) or die("M:".mysql_error());
      $_SESSION['Lx']=$x;$_SESSION['Ly']=$y;
    }else{
      //Unwalkable ocean tiles
      $_SESSION['errmsg']="<font color=red>Here thar be sea monsters!</font>";
    }
  }
  
  //-Do Attacks--------------------------------
  //No PvP-if Logout, 10min inactive, or Defensive
  //PVSent: If you move into any square with an enemy in it, it will attack you automatically. If there's more than one enemy in it, the weakest will attack, then the stronger, and so on. If your HP5. You can choose either "dynamic state" or "manual state". Dynamic will keep you in aggressive mode until you've been idle for 10 minutes, at which point it switches you to defensive mode until you return to move/hunt/fight. Manual will keep you in whatever mode you choose until you choose the other mode; even if you're idle for ten hours, you won't pass into defensive mode. Dynamic is the default state.
  if($_GET['pvp']){
    $target=$_GET['pvp'];
    $ply=1;
    
    $sql="select * from chars where nopvp=0 and id = " . $target;
  }else{
    if($_GET['attack']){ $target=$_GET['attack']; $mob=1;}
    $sql="select id,hp from mobs where x=".$_SESSION['Lx']." and y=".$_SESSION['Ly']." order by hp asc limit 1";
    $result = mysql_query($sql) or die("Mb1:".mysql_error());
    if (mysql_num_rows($result)>0)
      while ($row = mysql_fetch_array($result)){$target=$row['id'];$mob=2;}
    $sql="select * from mobs where id = " . $target;
    if($_GET['eat']||$_GET['drop']) $target=null;
  }
  //-------------------------------------------------------------
  if($target){
    $_SESSION['Lnopvp'] = 0;
    $result = mysql_query($sql) or die("Mb2: ".mysql_error());
    if (mysql_num_rows($result)>0){ //Is target online?
      while ($row = mysql_fetch_array($result)){ //Start the PVP! Woot!
        if($mob){  //Get Name
          switch($row['species']){ //NPC Name
            case 1: $name= "Gizir";$points=1;break;
            case 2: $name= "Peegini";$points=1;break;
            case 3: $name= "Gruton";$points=2;break;
            case 4: $name= "Sraty";$points=2;break;
            case 5: $name= "Kenina";$points=3;break;
            case 6: $name= "Fagella";$points=3;break;
            case 7: $name= "Spiralla";$points=4;break;
            case 8: $name= "Foruque";$points=4;break;
            case 9: $name= "Ajoit&eacute;i";$points=5;break;
            case 10: $name= "Warlord";$points=5;break;
                                }
        }else{  //Get Name
          $points=ceil($row['str']/4);
          $name=$row['name']." the ";
          switch($row['species']){
            case 2: $name.= "Sub-Athia";break;
            case 3: $name.= "Heifia";break;
            case 4: $name.= "Trahe";break;
            case 5: $name.= "Ogrepta";break;
            case 6: $name.= "Nigia";break;
            case 7: $name.= "Onago";break;
            case 8: $name.= "Swype";break;
            case 9: $name.= "Night Cat";break;
            case 10: $name.= "Erauq";break;
            case 11: $name.= "Nila";break;
            case 12: $name.= "Olashi";break;
            case 13: $name.= "Sky Cat";break;
            case 14: $name.= "Nickimiss";break;
            case 15: $name.= "Vofaye";break;
            case 16: $name.= "Ksracm";break;
            case 17: $name.= "Eshay";break;
            case 18: $name.= "Tlaemae";break;
            case 19: $name.= "Shugaray";break;
            case 20: $name.= "Ela";break;
            default: $name.= "Korat"; }
        }
        if($row['x']==$_SESSION['Lx']&&$row['y']==$_SESSION['Ly']){
          
          //Start the PvP
          $_SESSION['Lfp']=$_SESSION['Lfp']+1; //Increase hunger
          //Define some terms...
          $pvp=0;$lose=0; //Haven't won yet
          $enemystr=$row['str'];
          $enemyhp=$row['hp'];
          $playrhp=$_SESSION['Lhp'];
          $playrstr=$_SESSION['Lstr'];
          //Calculate fastest winner
          $playrmaxhits = $enemyhp / $playrstr;
          $enemymaxhits = $playrhp / $enemystr;
          if($enemymaxhits>$playrmaxhits)
            $maxhits = ceil($playrmaxhits);
          else
            $maxhits = ceil($enemymaxhits);
          
          // Calc how much life each has after the battle
          $enemyhitsfor=$enemystr * $maxhits;
          $playrhitsfor=$playrstr * $maxhits;
          $playrhp = $playrhp - $enemyhitsfor;
          $enemyhp = $enemyhp - $playrhitsfor;
          If ($playrhp <= 0) $playrhp = 0;
          
          If ($enemyhp <= 0){
            //Set flag and Calculate new HPs
            $pvp++;
          If ($playrhp <= 0) $playrhp = $enemystr;
          
          //Player hit last, so still has HP!
          //Show status message
          if($mob) $diemsg="die";
          else $diemsg="flee";
          if ($playrhitsfor>0) $_SESSION['msg']="You hit for ".$playrhitsfor." damage. ";
          else $_SESSION['msg']="You miss! ";
          $_SESSION['msg'].=$name." ".$diemsg."s! You win!";
          $enemyhp = 0;
          //Level up Player if necessary
          
          
          $_SESSION['Lpvp']=$_SESSION['Lpvp']+$points;
          $laststr=$_SESSION['Lstr'];
          switch(TRUE){
            case ($_SESSION['Lpvp']>=5000):  $_SESSION['Lstr']=20;  break;
            case ($_SESSION['Lpvp']>=2500):  $_SESSION['Lstr']=18;  break;
            case ($_SESSION['Lpvp']>=1200):  $_SESSION['Lstr']=16;  break;
            case ($_SESSION['Lpvp']>=600):  $_SESSION['Lstr']=14;  break;
            case ($_SESSION['Lpvp']>=300):  $_SESSION['Lstr']=12;  break;
            case ($_SESSION['Lpvp']>=150):  $_SESSION['Lstr']=10;  break;
            case ($_SESSION['Lpvp']>=75):  $_SESSION['Lstr']=8;  break;
            case ($_SESSION['Lpvp']>=25):  $_SESSION['Lstr']=6;  break;
            case ($_SESSION['Lpvp']>=10):  $_SESSION['Lstr']=4;
                     }
          //Show Level up Status Message
          if($laststr!=$_SESSION['Lstr']){
            if($laststr<$_SESSION['Lstr']){
              $_SESSION['errmsg']= "You feel stronger!";
            }else{
              $_SESSION['errmsg']= "You feel weaker!";
            }
          }
        }else{
          //Set flag and Calculate new HPs
          $lose++;
          $playrhp = 0;
          $_SESSION['msg']=$name." hits you for ".$enemyhitsfor." and wins! You flee!";
        }
      }else{
        $_SESSION['errmsg']= "<font color=red>They're nowhere near you!</font>";
      }
      //Respawn Enemies
      if ($mob){
        $x=$row['x'];$y=$row['y'];$points=0;
        if ($pvp||$enemyhp==0){ //Killed mob
          while($x==$row['x']&&$y==$row['y'])
          {list($x, $y) = findtile();}//Die!
          switch($row['species']){
            case 1: $enemyhp=30;break;
            case 2: $enemyhp=34;break;
            case 3: $enemyhp=40;break;
            case 4: $enemyhp=48;break;
            case 5: $enemyhp=58;break;
            case 6: $enemyhp=70;break;
            case 7: $enemyhp=84;break;
            case 8: $enemyhp=100;break;
            case 9: $enemyhp=118;break;
            case 10: $enemyhp=138;break;
                                }
        }
        $sql="update mobs set hp=".$enemyhp.", x=".$x.", y=".$y." where id=".$target;
        $result = mysql_query($sql) or die("Pv1:".mysql_error()."<br><font color=white>".$sql);
        //If Enemy is Player
      }else{
        $x=$row['x'];$y=$row['y'];
        if ($pvp) list($x, $y) = fleetile($row['x'],$row['y']);
        
        //Player Flees!
        $newstr=$row['str'];$newpvp=$row['pvp'];
        //Level up Enemy
        if($ply&&$lose){
          $newpvp=$row['pvp']+$_SESSION['Lstr']/2;
          switch(TRUE){
            case ($row['pvp']>5000):$newstr=20;  break;
            case ($row['pvp']>2500):$newstr=18;  break;
            case ($row['pvp']>1200):$newstr=16;  break;
            case ($row['pvp']>600):  $newstr=14;  break;
            case ($row['pvp']>300):  $newstr=12;  break;
            case ($row['pvp']>150):  $newstr=10;  break;
            case ($row['pvp']>75):  $newstr=8;  break;
            case ($row['pvp']>25):  $newstr=6;  break;
            case ($row['pvp']>10):  $newstr=4;
                     } //Switch true
        } //Player levels up
        //Calculate Pvp Enemy's HP
        $ko=0;
        if($enemyhp<1){$enemyhp=0;$ko=1;}
        $sql="update chars set hp=".$enemyhp.", ko=".$ko.", x=".$x.", y=".$y.", str=".$newstr.", pvp=".$newpvp." where id=".$target;
        $result = mysql_query($sql) or die("Pv2:".mysql_error()."<br><font color=white>".$sql);
      }
      if ($lose) list($x, $y) = fleetile($row['x'],$row['y']);//Flee!
      else{$x=$row['x'];$y=$row['y'];}
      $_SESSION['Lhp']=$playrhp;
      $_SESSION['Lx']=$x;
      $_SESSION['Ly']=$y;
      $sql="update chars set y=".$y.", x=".$x." where id = ".$_SESSION['Lid'].";";
      $result = mysql_query($sql) or die("M:".mysql_error());
    }//while row
  }else{ //Target is not online!
    if($mob==1)
      $_SESSION['errmsg']= "<font color=red>That creature doesn't exist!</font>";
    else{ //if mob!=1
      $sql="select * from chars where id = " . $target;
      $result = mysql_query($sql) or die("Mb2:".mysql_error());
      if (mysql_num_rows($result)<1)
        $_SESSION['errmsg']= "<font color=red>That player doesn't exist!</font>";  
      else
        $_SESSION['errmsg']= "<font color=red>They're offline right now!</font>";
    } //if mob
  }//else
  }//if target
    //------------------------------------------------------------------------
    
    //[speak] todo: some form of chat coding might go here
    
    //Do Calculations and Database!
    //Do Stats!
    if ($_SESSION['Lfp']<0) $_SESSION['Lfp']=0; //Hunger is at minimum!
  if ($_SESSION['Lfp']>$_SESSION['Lfpm']){ //Hunger points exceed maximum!
    $_SESSION['Lfp']=$_SESSION['Lfpm']-10; //Decrease hunger!
    $_SESSION['Lhp']=floor($_SESSION['Lhp']/2); //Decrease health!
  }
  if ($_SESSION['Lhp']>$_SESSION['Lhpm']) $_SESSION['Lhp']=$_SESSION['Lhpm'];
  
  //Health is at max!
  if ($_SESSION['Lhp']>9) $_SESSION['Lko']=0; //Regain consciousness!
  
  ///////////////////////////////////////////////////////////////////////////////////////////
  //  if ($_SESSION['Lhp']<1){$_SESSION['Lhp']=10;$_SESSION['Lko']=0;} //Debug - Heal 10hp when below 0...
  ///////////////////////////////////////////////////////////////////////////////////////////
  
  if ($_SESSION['Lhp']<1){ //Lose consciousness!
    $_SESSION['Lko']=1; //Knocked out!
    $_SESSION['Lhp']=0; //Health is at minimum!
  }
  
  $sql="update chars set hp=".$_SESSION['Lhp'].", hpm=".$_SESSION['Lhpm'].", ko=".$_SESSION['Lko'];
  $sql.=", fp=".$_SESSION['Lfp'].", fpm=".$_SESSION['Lfpm'].", str=".$_SESSION['Lstr'].", inv=".$_SESSION['Linv'];
  $sql.=", item=".$_SESSION['Litem'].", travel=".$_SESSION['Ltravel'].", hunting=".$_SESSION['Lhunting'];
  $sql.=", nopvp=".$_SESSION['Lnopvp'].", pvp=".$_SESSION['Lpvp'].", last='".date("Y-m-d H:i:s")."',nopvp=0 where id = ".$_SESSION['Lid'].";";
  $result = mysql_query($sql) or die("L:".mysql_error()."<br><font color=white>".$sql);
  
  //===========================================
  //[display]Logged In Display section
  
  //-Show Map-----------------------------------------------------------------------
  //Map Section Desu!
  /*
  //select map.type,map.x,map.y, items.id,items.type, chars.id,chars.name, mobs.id,mobs.species from map,items,chars,mobs where map.x between 69 and 72 and map.y=54 and (map.x=items.x and map.y=items.y or map.x=chars.x and map.y=chars.y or map.x=mobs.x and map.y=mobs.y) order by y,x;
  */
  
  //Get the onscreen information out of the database
  //Oh, I guess it's one query for each type of data. Once for players, once for items, once for PvP NPCs, and once for terrains.
  //If I redesigned the database, I could do a natural join and get it all at once, but joins can be risky. Google it. /=
  //$_SESSION['errmsg']="LID:".$_SESSION['Lid'];
  $sqlplayers="select * from chars where x between ".($_SESSION['Lx']-2)." and ".($_SESSION['Lx']+2)." and y between ".($_SESSION['Ly']-2)." and ".($_SESSION['Ly']+2)." and id!=".$_SESSION['Lid'].";";
  $result = mysql_query($sqlplayers) or die("<br>"."M1:".mysql_error());
  while ($row = mysql_fetch_array($result))
  {
    if($row['x']>0 && $row['y']>0){
      $p++;
      $player[$p]['id']=$row['id'];
      $player[$p]['name']=$row['name'];
      $player[$p]['x']=$row['x'];
      $player[$p]['y']=$row['y'];
      $player[$p]['nopvp']=$row['nopvp'];
      $player[$p]['ko']=$row['ko'];
      $player[$p]['hp']=$row['hp'];
      $player[$p]['hpm']=$row['hpm'];
      $player[$p]['last']=$row['last'];
    }
  }
  
  $sqlmobs="select * from mobs where x between ".($_SESSION['Lx']-2)." and ".($_SESSION['Lx']+2)." and y between ".($_SESSION['Ly']-2)." and ".($_SESSION['Ly']+2).";";
  $result = mysql_query($sqlmobs) or die("<br>"."M2:".mysql_error());
  while ($row2 = mysql_fetch_array($result))
  {
    $m++;
    $creature[$m]['id']=$row2['id'];
    $creature[$m]['species']=$row2['species'];
    $creature[$m]['x']=$row2['x'];
    $creature[$m]['y']=$row2['y'];
  }
  
  $sqlitems="select * from items where x between ".($_SESSION['Lx']-2)." and ".($_SESSION['Lx']+2)." and y between ".($_SESSION['Ly']-2)." and ".($_SESSION['Ly']+2)." ORDER BY type DESC;";
  $result = mysql_query($sqlitems) or die("<br>"."M3:".mysql_error());
  while ($row3 = mysql_fetch_array($result))
  {
    $i++;
    $item[$i]['id']=$row3['id'];
    $item[$i]['type']=$row3['type'];
    $item[$i]['x']=$row3['x'];
    $item[$i]['y']=$row3['y'];
  }
  
  $sqlterrain="select * from map where x between ".($_SESSION['Lx']-2)." and ".($_SESSION['Lx']+2)." and y between ".($_SESSION['Ly']-2)." and ".($_SESSION['Ly']+2)." order by y,x;";
  $result = mysql_query($sqlterrain) or die("<br>"."M4:".mysql_error());
  while ($row4 = mysql_fetch_array($result))
  {
    $t++;
    $terrain[$t]['type']=$row4['type'];
    $terrain[$t]['x']=$row4['x'];
    $terrain[$t]['y']=$row4['y'];
  }
  
  for ($ry=-2;$ry<=2;$ry++){
    //$x=$row['x']-$_SESSION['Lx']; $y=$row['y']-$_SESSION['Ly']; // $x position // $x=-2/+2
    echo "<tr height=96>\n";//640x480
    for ($rx=-2;$rx<=2;$rx++){
      $x=$_SESSION['Lx']+$rx; $y=$_SESSION['Ly']+$ry;
      
      //Terrains!-----------------------------------------------------------------------
      $tertab="<td height=96 width=128 valign=top align=center";
      if(($_SESSION['Lko']!=1)&& ($rx>-2&&$rx<2&&$ry>-2&&$ry<2)&& ($rx!=0||$ry!=0))
        $terlink="<a title='Go here!' href='?x=".$rx."&y=".$ry."'>";//One space away
      if($_SESSION['Lko']!=1){
        $w=".gif' border=0 align='absmiddle' title='Go ";
        switch($rx){
          case -1:if($ry==-1)  $terlink= $terlink."<img src='alu".$w."Northwest!'>";
            else if($ry==1)  $terlink= $terlink."<img src='ald".$w."Southwest!'>";
            else if($ry==0)  $terlink= $terlink."<img src='asl".$w."West!'>";
            break;
          case 0:  if($ry==-1)  $terlink= $terlink."<img src='asu".$w."North!'>";
            else if($ry==1)  $terlink= $terlink."<img src='asd".$w."South!'>";
            break;
          case 1:  if($ry==-1)  $terlink= $terlink."<img src='aru".$w."Northeast!'>";
            else if($ry==1)  $terlink= $terlink."<img src='ard".$w."Southeast!'>";
            else if($ry==0)  $terlink= $terlink."<img src='asr".$w."East!'>";
                  }
      }
      foreach ($terrain as $ter) {
        $ttype=$ter['type'];
        $tx=$ter['x'];
        $ty=$ter['y'];
        if($tx==$x&&$ty==$y){
          switch ($ttype) {
            case 1: $tertab.= " bgcolor=#c4b287 background='grass.jpg'";break;
            case 2: $tertab.= " bgcolor=#8cc874 background='swamp.jpg'";break;
            case 3: $tertab.= " bgcolor=#ccaa92 background='sand.jpg'";break;
            case 4: $tertab.= " bgcolor=#aeb6a7 background='forest.jpg'";break;
            case 5: $tertab.= " bgcolor=#66CC99 background='trees.jpg'";break;
            case 6: $tertab.= " bgcolor=#eaddd5 background='hill.jpg'";break;
            case 7: $tertab.= " bgcolor=#99CCCC background='delta.jpg'";break;
            case 8: $tertab.= " bgcolor=#d8d6d0 background='snow.jpg'";break;
            case 9: $tertab.= " bgcolor=#99CCCC background='island.jpg'";
                         }
          if($rx!=0||$ry!=0){
            switch ($ttype) {
              case 1: $tername= "Savannah";break;
              case 2: $tername= "Swampland";break;
              case 3: $tername= "Desert";break;
              case 4: $tername= "Forest";break;
              case 5: $tername= "Jungle";break;
              case 6: $tername= "Mountain";break;
              case 7: $tername= "Delta";break;
              case 8: $tername= "Tundra";break;
              case 9: $tername= "Island";break;
              default:
                if($ttype==10)
                  $tername= "Lake";
                if($_SESSION['Lid']<3){ //GMs
                  
                }else if(($_SESSION['Lspecies']==5|| $_SESSION['Lspecies']==10||
                                                               $_SESSION['Lspecies']==12|| $_SESSION['Lspecies']==13)&&
                         $ttype==10){ //Water Traversers
                           
                         }else{
                           $terlink= "";
                         }
                           } //Switch
          }
        } //Current Square
      } //All terrains!
      
      if($rx==0&&$ry==0){
        $_SESSION['terrain']=$ttype;  //Self
        $tername= "<a title='Read description' href='?showchar=".$_SESSION['Lid'];
        $tername.= "'>".$_SESSION['Lname']."</a> ";
        $tername.= "(".$x.".".$y.")";
      }
      $tertab.=">\n<font size=-1>";
      if(!$tername){
        $tername= "Sea";
        if(!($_SESSION['Lid']<3))
          $terlink="";
      }
      if($_SESSION['Lko']!=1) $tername.= "</a>";
      $tername.= "<br>\n";
      echo $tertab."<div style='overflow:hidden;height:96px;width:128px;'>".$terlink.$tername;
      $tertab="";$terlink="";$tername="";
      
      //Players!-----------------------------------------------------------------------
      if(isset($player))
        foreach ($player as $char) {
          $cid=$char['id'];
          $cname=$char['name'];
          $cx=$char['x'];
          $cy=$char['y'];
          $gray=$char['nopvp'];
          $red=$char['ko'];
          $chp=$char['hp'];
          $chpg=$char['hpm']*0.8;
          if($chp>$chpg) $green=1;
          $clast=$char['last'];
          //      if((time()-$clast)>(15*60)){ //Fifteen minutes have passed
          //$result = mysql_query("update chars set nopvp=1 where id='" . $cid . "' limit 1") or die("NoPvp:".mysql_error());
          //      }
          
          if($cx==$x&&$cy==$y){
            echo "<a title='Read description' href='?showchar=".$cid."'>";
            
            if($gray)
              echo "<img src='stato.png' border=0 align='absmiddle' title='Offline'>";
            else if($red)
              echo "<img src='statk.png' border=0 align='absmiddle' title='Unconscious'>";
            else if($green)
              echo "<img src='stath.png' border=0 align='absmiddle' title='Healthy'>"; //80% of health
            else
              echo "<img src='statu.png' border=0 align='absmiddle' title='Wounded'>";
            
            echo $cname."</a>";
            
            if($cx==$_SESSION['Lx']&&$cy==$_SESSION['Ly']){
              if($_SESSION['Litem']==8&&!$green){
                echo " <a href='?heal=".$cid."'>";
                echo "<img src='heal.png' border=0 align='absmiddle' title='Heal ".$cname."!'></a>";
              }
              
              
              if($_SESSION['Lko']!=1&&!$red&&!$gray&&$ttype>0){
                if($_SESSION['Litem']==8&&!$green)
                  echo "/";
                echo "<a href='?pvp=".$cid."'>";
                echo "<img src='pvp.png' border=0 align='absmiddle' title='Attack ".$cname."!'></a>";
              }
            }
            
            echo "<br>";
          }
        }//Foreach player
      
      //Creatures!-----------------------------------------------------------------------
      $already=0;
      if(isset($creature))
        foreach ($creature as $mob) {
          $mid=$mob['id'];
          $mspecies=$mob['species'];
          $mx=$mob['x'];
          $my=$mob['y'];
          if($mx==$x&&$my==$y){
            echo "<a style='border:1px solid #ff0000;border-left:0px;border-top:0px;border-right:0px;text-decoration:none;' title='Read description' href='?mob=".$mid."'>";
            switch($mspecies){
              case 1: $npcname="Gizir";break;
              case 2: $npcname= "Peegini";break;
              case 3: $npcname= "Gruton";break;
              case 4: $npcname= "Sraty";break;
              case 5: $npcname= "Kenina";break;
              case 6: $npcname= "Fagella";break;
              case 7: $npcname= "Spiralla";break;
              case 8: $npcname= "Foruque";break;
              case 9: $npcname= "Ajoit&eacute;i";break;
              case 10: $npcname= "Warlord";break;
                            }
            echo "<font style='color:#ff0000;'>".$npcname."</font></a>";

            if(abs($mx-$_SESSION['Lx'])<2&&abs($my-$_SESSION['Ly'])<2&&$_SESSION['Lko']!=1&&($already==0 || $already==1&&$mx-$_SESSION['Lx']==0&&$my-$_SESSION['Ly']==0)){
              if($mx==$_SESSION['Lx']&&$my==$_SESSION['Ly'])
                echo " <a href='?attack=".$mid."'>";
              else
                echo " <a href='?x=".($mx-$_SESSION['Lx'])."&y=".($my-$_SESSION['Ly'])."'>";
              echo "<img src='npc.png' border=0 align='absmiddle' title='Attack ".$npcname."!'></a>";
              $already=1;
            }
            echo "<br>";
          }
        }//Foreach creature
      
      //Items!-----------------------------------------------------------------------
      if(isset($item))
        foreach ($item as $itm) {
          $iid=$itm['id'];
          $itype=$itm['type'];
          $ix=$itm['x'];
          $iy=$itm['y'];
          if($ix==$x&&$iy==$y&&$x>0&&$y>0){
            echo "<a title='Read description' href='?show=".$iid."'>";
            switch($itype){
              case 1:
              case 2:
              case 3:
              case 9:
                echo "Carcass";
                echo "</a>";
                if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                  if($_SESSION['Lko']!=1){
                    if($_SESSION['Linv']==0){
                      echo " <a href='?eat=".$iid."'><img src='eat.png' border=0 align='absmiddle' title='Eat Carcass!'></a>/<a href='?drag=".$iid."'><img src='get.png' border=0 align='absmiddle' title='Drag Carcass!'></a>";
                    }else{
                      echo " <a href='?eat=".$iid."'><img src='eat.png' border=0 align='absmiddle' title='Eat Carcass!'></a>";
                    }
                  }
                }
                break;
              case 4: echo "Preda Ben";
                echo "</a>";
                if($_SESSION['Lko']!=1){
                  if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                    echo " <a href='?atk=".$iid."'>";
                    echo "<img src='pry.png' border=0 align='absmiddle' ";
                    echo "title='Attack Preda Ben!'></a>";
                  }
                } break;
              case 5: echo "Helk";
                echo "</a>";
                if($_SESSION['Lko']!=1){
                  
                  
                  if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                    echo " <a href='?atk=".$iid."'>";
                    echo "<img src='pry.png' border=0 align='absmiddle' ";
                    echo "title='Attack Helk!'></a>";
                  }
                } break;
              case 6: echo "Quomai";
                echo "</a>";
                if($_SESSION['Lko']!=1){
                  
                  
                  if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                    echo " <a href='?atk=".$iid."'>";
                    echo "<img src='pry.png' border=0 align='absmiddle' ";
                    echo "title='Attack Quomai!'></a>";
                  }
                } break;
              case 7: echo "Egg";
                echo "</a>";
                if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                  echo " <a href='?eat=".$iid."'>";
                  echo "<img src='eat.png' border=0 align='absmiddle' ";
                  echo "title='Eat Egg!'></a>";
                } break;
              case 8: echo "Healer Nut";
                echo "</a>";
                if($ix==$_SESSION['Lx']&&$iy==$_SESSION['Ly']){
                  
                  
                  if($_SESSION['Linv']==0&&$_SESSION['Lko']!=1){
                    echo " <a href='?eat=".$iid."'>";
                    echo "<img src='eat.png' border=0 align='absmiddle' ";
                    echo "title='Eat Healer Nut!'></a>/<a href='?get=".$iid."'>";
                    echo "<img src='get.png' border=0 align='absmiddle' ";
                    echo "title='Get Healer Nut!'></a>";
                  }else{
                    echo " <a href='?eat=".$iid."'>";
                    echo "<img src='eat.png' border=0 align='absmiddle' ";
                    echo "title='Eat Healer Nut!'></a>";
                  }
                }
                         }//Switch
            echo "<br>";
          }//If xy...
        }//Foreach Item
      
      //end tags
      echo "</font></div></td>\n";
    }//For X
    echo "</tr>\n";
  }//For Y
  
  echo "</table>\n<div style='background-color:white;text-align:center;width:640px;'>";
  echo "<table border=0 width=100%><tr><td align=left valign=top>";
  if($_SESSION['Lko']==1){
    echo '<font color=red>Recuperating!</font> ';
  }else if(($_SESSION['Lfpm']*.8)<$_SESSION['Lfp']){
    echo '<font color=red>Starving!</font> ';
  }
  echo "HP: ".$_SESSION['Lhp']."/".$_SESSION['Lhpm']." - Hunger: ".$_SESSION['Lfp']."/".$_SESSION['Lfpm'];
  if($_SESSION['Litem']>0){
    echo " - Carrying: ";
    switch($_SESSION['Litem']){
      case 1:
      case 9: $itemname= "Preda Carcass"; break;
      case 2: $itemname= "Helk Carcass"; break;
      case 3: $itemname= "Quomai Carcass"; break;
      case 8: $itemname="Healer Nut"; break;
      default: echo "Void. Contact Admins.";
                             }
    echo $itemname." - \n";
    
    if($_SESSION['Litem']==8){
      echo "<a href='?bite=".$_SESSION['Linv']."'><img src='eat.png' border=0 align='absmiddle' ";
      echo "title='Eat ".$itemname."!'></a>/";
    }
    echo "<a href='?drop=".$_SESSION['Linv']."'><img src='drop.png' border=0 align='absmiddle' ";
    echo "title='Drop ".$itemname."!'></a>";
  }
  //===========================================
  //[GM] Section for administrators
  
  //EditorMode!-----------------------------------------------------------------------
  if($_SESSION['Lid']<5){
    echo "</td><form action=index.php method=post><td><select name=newterrain>";
    //Loop through all terrain types (It's the easiest way)
    for ($l=0;$l<=10;$l++){
      echo "<option ";
      //Select the current terrain type
      if ($_SESSION['terrain']==$l) echo "SELECTED ";
      echo "value=".$l.">";
      //Show each terrain type's name
      switch ($l) {
        case 0: echo "Sea"; break;
        case 1: echo "Savannah"; break;
        case 2: echo "Swampland"; break;
        case 3: echo "Desert"; break;
        case 4: echo "Forest"; break;
        case 5: echo "Jungle"; break;
        case 6: echo "Mountain"; break;
        case 7: echo "Delta"; break;
        case 8: echo "Tundra"; break;
        case 9: echo "Island"; break;
        case 10: echo "Lake"; break;
                 }
    }
    echo "</select><input type=submit value=Alter><input type=hidden name=editterrain value=editterrain>";
  }
  //StopEditorMode!-----------------------------------------------------------------------
  echo "</td></form><td align=right valign=top>\n<a href='?x=0&y=0'>Refresh!</a></td></tr></table></div>";
  
  //Show red error messages here
  if($_SESSION['errmsg']){
    echo "\n<div style='background-color:white;text-align:center;width:640px;'><font color=red><b>";
    echo $_SESSION['errmsg']."</b></font></div>";
    $_SESSION['errmsg']=null;
  }
  
  //Show action result messages here
  if($_SESSION['msg']){
    echo "\n<div style='background-color:white;text-align:center;width:640px;'>";
    echo $_SESSION['msg']."</div>";
    $_SESSION['msg']=null;
  }
?>