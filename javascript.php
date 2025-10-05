<script type="text/javascript"><!--
  //used in login2.php and login4.php
  
  function toggle (switcher) { // followed by list of IDs of elements to toggle
    for(var i = 0; i < arguments.length; i++) {
      var element
          var el = document.getElementById( arguments[i] );
      if(!el) throw complaining("Failed to find element with id='"
                                + arguments[i] + "' in " + document.location );
      
      var behidden;
      if(i == 0)
      { el.style.display =  'block' ; behidden = true ;  }
      else { el.style.display =  'none'; behidden = false;  }
    }
    
    return false;
  }
  
  function complaining () {
    var _ = [];
    for(var i = 0; i < arguments.length; i++) { _.push(arguments[i]) }
    _ = _.join("");
    if(! _.length) out = "Unknown error!?!";
    void alert(_);
    return new Error(_,_);
  }
  
  function Checkval(){
    if(! document.getElementById)
      throw complaining("Bad Javascript", "Bad Javascript");
    
    var sel = document.specie.species.selectedIndex;
    var val = document.specie.species.options[sel].value;
    switch(true){
      case(val==1):toggle('a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
        case(val==2):toggle('b','a','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
          case(val==3):toggle('c','b','a','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
            case(val==4):toggle('d','b','c','a','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
              case(val==5):toggle('e','b','c','d','a','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
                case(val==6):toggle('f','b','c','d','e','a','g','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
                  case(val==7):toggle('g','b','c','d','e','f','a','h','i','j','k','l','m','n','o','p','q','r','s','t');break;
                    case(val==8):toggle('h','b','c','d','e','f','g','a','i','j','k','l','m','n','o','p','q','r','s','t');break;
                      case(val==9):toggle('i','b','c','d','e','f','g','h','a','j','k','l','m','n','o','p','q','r','s','t');break;
                        case(val==10):toggle('j','b','c','d','e','f','g','h','i','a','k','l','m','n','o','p','q','r','s','t');break;
                          case(val==11):toggle('k','b','c','d','e','f','g','h','i','j','a','l','m','n','o','p','q','r','s','t');break;
                            case(val==12):toggle('l','b','c','d','e','f','g','h','i','j','k','a','m','n','o','p','q','r','s','t');break;
                              case(val==13):toggle('m','b','c','d','e','f','g','h','i','j','k','l','a','n','o','p','q','r','s','t');break;
                                case(val==14):toggle('n','b','c','d','e','f','g','h','i','j','k','l','m','a','o','p','q','r','s','t');break;
                                  case(val==15):toggle('o','b','c','d','e','f','g','h','i','j','k','l','m','n','a','p','q','r','s','t');break;
                                    case(val==16):toggle('p','b','c','d','e','f','g','h','i','j','k','l','m','n','o','a','q','r','s','t');break;
                                      case(val==17):toggle('q','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','a','r','s','t');break;
                                        case(val==18):toggle('r','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','a','s','t');break;
                                          case(val==19):toggle('s','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','a','t');break;
                                            case(val==20):toggle('t','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','a');break;
                                              }
  }
//--></script>
