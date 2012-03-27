addStartupFunction(enableUserMenu);
addStartupFunction(enableClosePop);
addStartupFunction(enableGameFilters);
addStartupFunction(enableAjaxRecheck);

/**
 * Gets the ID of the logged-in user, if any.
 * 
 * @returns ID of the logged-in user, or null if none.
 */
function getUserID() {
  var useropts = document.getElementById("useroptions");
  if(useropts)
    return useropts.getAttribute("data-userid");
}

/**
 * Adds a function as a window onload function, supporting multiple functions.
 * 
 * @param func
 *            Function to run once the page finishes loading
 */
function addStartupFunction(func) {
  if(window.addEventListener) // W3C
    window.addEventListener("load", func, false);
  else if(window.attachEvent) // MS
    window.attachEvent("onload", func);
}

/**
 * Enables showing the user menu by clicking on the username.
 */
function enableUserMenu() {
  var userlink = document.getElementById("whodat");
  if(userlink) {
    userlink.onclick = toggleUserMenu;
    userlink.className = "expand";
  }
}

/**
 * Toggles whether the user menu displays.
 * 
 * @return False if the user menu was successfully toggled.
 */
function toggleUserMenu() {
  var usermenu = document.getElementById("usermenu");
  if(usermenu) {
    if(usermenu.style.display == "block") {
      usermenu.style.display = "";
      document.closePop = false;
      usermenu.trigger.className = "expand";
    } else {
      usermenu.style.display = "block";
      this.className = "collapse";
      usermenu.trigger = this;
      document.closePop = toggleUserMenu;
    }
    usermenu.trigger.blur();
    return false;
  }
  return true;
}

/**
 * Enables clicking anywhere on the window to close whatever popup is open.
 */
function enableClosePop() {
  document.onclick = closePop;
  document.closePop = false;
}

/**
 * Close any open popup, unless we just opened it.
 * 
 * @param e
 *            W3C event object, or nothing to use IE event object from
 *            window.event
 */
function closePop(e) {
  var target = false;
  if(e)
    target = e.target;
  else if(window.event)
    target = window.event.srcElement;
  while(target) {
    if(target.className == "collapse" || target.className == "collapsed")
      return;
    target = target.parentNode;
  }
  if(document.closePop)
    document.closePop();
}

/**
 * Enables changing the game filters on pages that have game filters.
 */
function enableGameFilters() {
  var hasGames = false;
  var divs = document.getElementsByTagName("div");
  for( var d = 0; d < divs.length && !hasGames; d++)
    hasGames = divs[d].className.split(" ").indexOf("games") != -1;
  if(!hasGames)
    return;
  window.gamefilter = "";
  var search = document.getElementById("gamesearch");
  if(search) {
    var input = search.getElementsByTagName("input");
    if(input && input.length) {
      input[0].onkeyup = searchGames;
      document.onkeydown = startOrClearGameSearch;
    }
    search.style.display = "block";
  }
  var filters = document.getElementById("gamefilters");
  if(filters) {
    var onlis = new Array();
    var offlis = new Array();
    window.gamespec = +filters.attributes["data-filter"].nodeValue;
    var lis = filters.getElementsByTagName("li");
    for( var i = 0; i < lis.length; i++)
      switch(lis[i].id) {
        case "coopon":
          lis[i].style.display = window.gamespec & 1 ? "inline" : "none";
          onlis[0] = lis[i];
          break;
        case "coopoff":
          lis[i].style.display = window.gamespec & 1 ? "none" : "inline";
          offlis[0] = lis[i];
          break;
        case "multion":
          lis[i].style.display = window.gamespec & 2 ? "inline" : "none";
          onlis[1] = lis[i];
          break;
        case "multioff":
          lis[i].style.display = window.gamespec & 2 ? "none" : "inline";
          offlis[1] = lis[i];
          break;
        case "achieveon":
          lis[i].style.display = window.gamespec & 4 ? "inline" : "none";
          onlis[2] = lis[i];
          break;
        case "achieveoff":
          lis[i].style.display = window.gamespec & 4 ? "none" : "inline";
          offlis[2] = lis[i];
          break;
        case "leaderon":
          lis[i].style.display = window.gamespec & 8 ? "inline" : "none";
          onlis[3] = lis[i];
          break;
        case "leaderoff":
          lis[i].style.display = window.gamespec & 8 ? "none" : "inline";
          offlis[3] = lis[i];
          break;
      }
    for( var i = 0; i < onlis.length; i++) {
      onlis[i].alternate = offlis[i];
      offlis[i].alternate = onlis[i];
      onlis[i].onclick = toggleGameFilter;
      offlis[i].onclick = toggleGameFilter;
    }
    filters.style.display = "block";
    filterGames();
  }
}

/**
 * Hide games that don't match the current filter and unhide games that do.
 */
function filterGames() {
  if(window.filterTimeout)
    clearTimeout(window.filterTimeout);
  var divs = document.getElementsByTagName("div");
  for( var d = 0; d < divs.length; d++)
    if(divs[d].className.split(" ").indexOf("games") != -1) {
      var shown = 0;
      var tables = divs[d].getElementsByTagName("table");
      for( var t = 0; t < tables.length; t++)
        if(tables[t].getAttribute("data-specs") == "" || +tables[t].getAttribute("data-specs") & window.gamespec) {
          var th = tables[t].getElementsByTagName("th");
          if(th && th.length && th[0].title.toLowerCase().indexOf(window.gamefilter) == -1)
            tables[t].style.display = "none";
          else {
            tables[t].style.display = "";
            shown++;
          }
        } else
          tables[t].style.display = "none";
      var noresults = divs[d].getElementsByTagName("p");
      if(noresults && noresults.length)
        noresults = noresults[0];
      else
        noresults = false;
      if(shown < 1) {
        if(noresults)
          noresults.style.display = "";
        else {
          noresults = document.createElement("p");
          noresults.className = "info";
          noresults.appendChild(document.createTextNode("No games match the criteria."));
          divs[d].appendChild(noresults);
        }
      } else if(noresults)
        noresults.style.display = "none";
    }
}

/**
 * Toggles a game filter on or off.
 * 
 * @return False if the game filter was successfully toggled.
 */
function toggleGameFilter() {
  this.alternate.style.display = "";
  this.style.display = "none";
  if(+this.getAttribute("data-filter") > 0)
    window.gamespec ^= +this.getAttribute("data-filter");
  else
    window.gamespec |= -this.getAttribute("data-filter");
  filterGames();
  if(getUserID())
    postAsync("/games/filter.php", function(req, args) {}, null, "specs=" + window.gamespec);
  return false;
}

function searchGames() {
  window.gamefilter = this.value.toLowerCase();
  if(window.filterTimeout)
    clearTimeout(window.filterTimeout);
  window.filterTimeout = setTimeout(filterGames, 100);
}

function startOrClearGameSearch(e) {
  var keycode = (e || window.event).keyCode;
  if(keycode == 111 || keycode == 191) { // forward slash (numpad or keyboard)
    var srch = document.getElementById("gamesearch");
    if(srch) {
      var fld = srch.getElementsByTagName("input");
      if(fld && fld.length && document.activeElement != fld[0]) {
        fld[0].focus();
        return false;
      }
    }
  } else if(keycode == 27) { // escape
    var srch = document.getElementById("gamesearch");
    if(srch) {
      var fld = srch.getElementsByTagName("input");
      if(fld && fld.length) {
        window.gamefilter = "";
        fld[0].blur();
        fld[0].value = "";
        filterGames();
      }
    }
  }
}

/**
 * Enables ajax for recheck links, if any.
 */
function enableAjaxRecheck() {
  links = document.getElementsByTagName("a");
  for( var l = 0; l < links.length; l++)
    if(links[l].href.indexOf("/recheck.php") > -1)
      links[l].onclick = reCheck;
}

/**
 * Performs an ajax recheck.
 * 
 * @returns False if the ajax recheck was requested
 */
function reCheck() {
  getAsync(this.href + "&json", reCheckFinished, this);
  return false;
}
/**
 * Updates the display after an ajax recheck.
 * 
 * @param req
 *            XmlHttpRequest object with results.
 * @param link
 *            Link that triggered the ajax recheck.
 */
function reCheckFinished(req, link) {
  var result = eval("(" + req.responseText + ")");
  if(result.success) {
    var li = link.parentElement;
    while(li.firstChild)
      li.removeChild(li.firstChild);
    li.appendChild(document.createTextNode(result.text));
  } else
    alert(result.reason);
}

/**
 * Submit an asynchronous HTTP request using the GET method.
 * 
 * @param url
 *            URL to request. May contain querystring parameters, and usually
 *            will.
 * @param finished
 *            Function to call when the request has completed. Should accept two
 *            arguments: the XMLHttpRequest object with the results, and the
 *            args parameter passed to this function.
 * @param args
 *            Any argument(s) the completion function may need. Use an array to
 *            pass multiple values.
 * @return The XMLHttpRequest object on success, or false on failure.
 */
function getAsync(url, finished, args) {
  var req = ajaxRequestObject();
  if(req == null) {
    alert("your browser supports javascript but not ajax.  please update your browser or try again with javascript off.");
    return false;
  }
  req.onreadystatechange = function() {
    if(req.readyState == 4)
      finished(req, args);
  };
  req.open("GET", url, true);
  req.send(null);
  return req;
}

/**
 * Submit an asynchronous HTTP request using the POST method.
 * 
 * @param url
 *            URL to POST request. May contain querystring parameters.
 * @param finished
 *            Function to call when the request has completed. Should accept two
 *            arguments: the XMLHttpRequest object with the results, and the
 *            args parameter passed to this function.
 * @param args
 *            Any argument(s) the completion function may need. Use an array to
 *            pass multiple values.
 * @param params
 *            POST data for the request. May be a string formatted
 *            var1=data1&var2=data2 or an array of strings formatted var=data.
 * @return The XMLHttpRequest object on success, or false on failure.
 */
function postAsync(url, finished, args, params) {
  var req = ajaxRequestObject();
  if(req == null) {
    alert("your browser supports javascript but not ajax.  please update your browser or try again with javascript off.");
    return false;
  }
  req.onreadystatechange = function() {
    if(req.readyState == 4)
      finished(req, args);
  };
  req.open("POST", url, true);
  var data = params instanceof Array ? params.join("&") : params;
  req.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  req.send(data);
  return req;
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

if(!Array.prototype.indexOf) {
  Array.prototype.indexOf = function(searchElement) {
    "use strict";
    if(this == null) {
      throw new TypeError();
    }
    var t = Object(this);
    var len = t.length >>> 0;
    if(len === 0) {
      return -1;
    }
    var n = 0;
    if(arguments.length > 0) {
      n = Number(arguments[1]);
      if(n != n) { // shortcut for verifying if it's NaN
        n = 0;
      } else if(n != 0 && n != Infinity && n != -Infinity) {
        n = (n > 0 || -1) * Math.floor(Math.abs(n));
      }
    }
    if(n >= len) {
      return -1;
    }
    var k = n >= 0 ? n : Math.max(len - Math.abs(n), 0);
    for(; k < len; k++) {
      if(k in t && t[k] === searchElement) {
        return k;
      }
    }
    return -1;
  };
}
