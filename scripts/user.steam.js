switch(location.host) {
  case "steamcommunity.com":
    var path = location.pathname.replace(/^\/+|\/$/, "").split("/");
    if(path.length > 1) {
      var userID = path[1];
      if(path[0] == "id")
        userID = userUrlToID(userID);
      var main = document.getElementById("mainContents");
      if(main) {
        // user profile page
        if(path.length == 2) {
          // link to friend page on steampressure
          addFriendLinkToHeader(main, userID);
          // link recommended games
          var pb = document.getElementById("profileBlock");
          if(pb)
            for( var rec = pb.firstChild; rec; rec = rec.nextSibling)
              if(rec.nodeName.toLowerCase() == "div" && rec.className == "profileRecommendation")
                for( var foot = rec.firstChild; foot; foot = foot.nextSibling)
                  if(foot.nodeName.toLowerCase() == "div" && foot.className == "profileRecommendationFooter") {
                    for( var comment = foot.firstChild; comment; comment = comment.nextSibling)
                      if(comment.nodeName.toLowerCase() == "a") {
                        var link = document.createElement("a");
                        link.className = comment.className;
                        link.href = "http://steampressure.track7.org/games/" + comment.href.match(/recommended\/([0-9]+)/)[1];
                        link.style.marginLeft = ".5em";
                        link.style.marginRight = ".25em";
                        comment.parentNode.insertBefore(link, comment.nextSibling);
                        var img = document.createElement("img");
                        img.src = "http://steampressure.track7.org/favicon.ico";
                        img.style.verticalAlign = "middle";
                        img.style.marginRight = ".5em";
                        link.appendChild(img);
                        link.appendChild(document.createTextNode("Pressure"));
                        break;
                      }
                    break;
                  }
        } else {
          // link to friend page
          var bgtop = document.getElementById("BG_top");
          if(bgtop)
            addFriendLinkToHeader(bgtop, userID);
          // link games
          switch(path[2]) {
            case "games":
              for( var gltc = main.firstChild; gltc; gltc = gltc.nextSibling)
                if(gltc.nodeName.toLowerCase() == "div" && gltc.className == "games_list_tab_content") {
                  for( var game = gltc.firstChild; game; game = game.nextSibling)
                    if(game.nodeName.toLowerCase() == "div" && game.className == "gameListRow")
                      addGameLinkControl(game);
                  break;
                }
              break;
            case "wishlist":
              var wishlist = document.getElementById("wishlist_items");
              if(wishlist)
                for( var game = wishlist.firstChild; game; game = game.nextSibling)
                  if(game.nodeName.toLowerCase() == "div" && game.className.substring(0, 12) == "wishlistRow ")
                    addGameLinkControl(game);
              break;
            case "recommended":
              for( var gltc = main.firstChild; gltc; gltc = gltc.nextSibling)
                if(gltc.nodeName.toLowerCase() == "div" && gltc.className == "games_list_tab_content") {
                  for( var game = gltc.firstChild; game; game = game.nextSibling)
                    if(game.nodeName.toLowerCase() == "div" && game.className == "recommendationRow") {
                      var gameID = game.id.substring(5);
                      var divs = game.getElementsByTagName("div");
                      for( var d = 0; d < divs.length; d++)
                        if(divs[d].className == "recommendationButtons") {
                          var link = document.createElement("a");
                          link.href = "http://steampressure.track7.org/games/" + gameID;
                          link.className = "recommendation_btn";
                          divs[d].insertBefore(link, divs[d].firstChild);
                          var img = document.createElement("img");
                          img.src = "http://steampressure.track7.org/favicon.ico";
                          img.style.verticalAlign = "middle";
                          img.style.marginRight = ".5em";
                          link.appendChild(img);
                          link.appendChild(document.createTextNode("Pressure"));
                          break;
                        }
                    }
                  break;
                }
              break;
          }
        }
      }
    }
    break;
  case "store.steampowered.com":
    var path = location.pathname.replace(/^\/+|\/$/, "").split("/");
    if(path.length) {
      var gameID = path[1];
      var main = document.getElementById("main_content");
      if(main) {
        for( var title = main.firstChild; title; title = title.nextSibling)
          if(title.nodeName.toLowerCase() == "div" && title.className == "page_title_area game_title_area") {
            for( var head = title.firstChild; head; head = head.nextSibling)
              if(head.nodeName.toLowerCase() == "div" && head.className == "apphub_HeaderStandardTop") {
                for( var name = head.firstChild; name; name = name.nextSibling)
                  if(name.nodeName.toLowerCase() == "div" && name.className == "apphub_AppName") {
                    var link = document.createElement("a");
                    link.href = "http://steampressure.track7.org/games/" + gameID;
                    link.title = "See this game on SteamPressure";
                    link.style.marginLeft = ".5em";
                    link.style.marginRight = ".25em";
                    link.style.position = "relative";
                    link.style.top = "-2px";
                    name.appendChild(link);
                    var img = document.createElement("img");
                    img.src = "http://steampressure.track7.org/favicon.ico";
                    img.style.width = "16px";
                    img.style.height = "16px";
                    img.style.verticalAlign = "middle";
                    link.appendChild(img);
                    break;
                  }
                break;
              }
            break;
          }
      }
    }
    break;
}

/**
 * Get the numeric ID for the user if on a custom-URL page.
 * 
 * @param custom
 *            User-specific part of custom URL.
 * @returns Numeric ID.
 */
function userUrlToID(custom) {
  var xhr = ajaxRequestObject();
  if(xhr) {
    xhr.open("GET", "http://steamcommunity.com/id/" + custom + "?xml=1", false);
    xhr.send(null);
    if(xhr.status == 200) {
      var m = xhr.responseText.match(/<steamID64>([0-9]+)<\/steamID64>/);
      if(m && m.length > 1)
        return m[1];
    }
  }
  return "";
}

/**
 * Add a link to the user's friend page in the header next to the username.
 * 
 * @param h1parent
 *            Parent tag whose first h1 has the username.
 * @param userID
 *            Numeric user ID of the user.
 */
function addFriendLinkToHeader(h1parent, userID) {
  for( var h1 = h1parent.firstChild; h1; h1 = h1.nextSibling)
    if(h1.nodeName.toLowerCase() == "h1") {
      var link = document.createElement("a");
      link.href = "http://steampressure.track7.org/friends/" + userID;
      link.title = "See this user’s games on SteamPressure";
      link.style.marginLeft = ".5em";
      h1.appendChild(link);
      var img = document.createElement("img");
      img.src = "http://steampressure.track7.org/favicon.ico";
      img.alt = "SP";
      link.appendChild(img);
      break;
    }
}

/**
 * Adds a link to the game on SteamPressure, in the style of bottom controls
 * from fullscreen Steam game lists.
 * 
 * @param game
 *            A game-specific div element with id in the form game_<GAMEID>.
 */
function addGameLinkControl(game) {
  var gameID = game.id.substring(5);
  var divs = game.getElementsByTagName("div");
  for( var d = 0; d < divs.length; d++)
    if(divs[d].className == "bottom_controls") {
      var link = document.createElement("a");
      link.href = "http://steampressure.track7.org/games/" + gameID;
      link.className = "pullup_item";
      divs[d].appendChild(link);
      var imgdiv = document.createElement("div");
      imgdiv.className = "menu_ico";
      link.appendChild(imgdiv);
      var img = document.createElement("img");
      img.src = "http://steampressure.track7.org/favicon.ico";
      imgdiv.appendChild(img);
      link.appendChild(document.createTextNode("Pressure"));
      break;
    }
}

/**
 * Get an XMLHttpRequest object from the best available of three options.
 * 
 * @return XMLHttpRequest object.
 */
function ajaxRequestObject() {
  var req = null;
  try {
    // modern browsers and internet explorer 7+
    req = new XMLHttpRequest();
  } catch(e) {
    try {
      // internet explorer 6
      req = new ActiveXObject("Msxml2.XMLHTTP");
    } catch(e) {
      try {
        // older internet explorer
        req = new ActiveXObject("Microsoft.XMLHTTP");
      } catch(e) {} // couldn't get an http request object
    }
  }
  return req;
}
