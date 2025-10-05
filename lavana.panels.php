<?php
  //===========================================
  //[headers]Set up each page type's header
  //More page details and scripting are contained within the page for the section (ie: showchar.php)
  //-Show Character, Mob, Faq, Ranks, Creatures, Species, Players, Screens, Contact, Map--------------
    switch(true){
      case $showchar: include('showchar.php'); break;
      case $_GET['mob']: include('showmob.php'); break;
      case $_GET['show']: include('show.php'); break;
      case $area=="faq": include('faq.php'); break;
      case $area=="ranks": include('showranks.php'); break;
      case $area=="creatures": include('showcrt.php'); break;
      case $area=="species": include('showspc.php'); break;
      case $area=="players": include('showply.php'); break;
      case $area=="screens": include('screenshot.php'); break;
      case $area=="contact": include('showgms.php'); break;
      case $area=="map": include('map.php'); break;
    }
    echo "<form action=index.php method=post><input type=submit value='Back to Lavana!'></form>\n";
    echo "</td></tr></table>\n";
?>