<?php
  define('MAX_GAMES', 16);
  $start = microtime(true);
  define('STORE_URL', 'http://store.steampowered.com/app/');  // add game id to the end
  define('HTML_SPECS', '<div class="game_area_details_specs">');
  define('HTML_IMG_START', 'http://cdn.store.steampowered.com/public/images/ico/ico_');
  define('HTML_IMG_END', '.gif');
  define('HTML_NAME_START', '<div class="name">');
  define('HTML_NAME_END', '</div>');

  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';

  $newgames = $db->Get('select id, name from games where specs is null limit ' . MAX_GAMES);
  if($newgames->IsError())
    die('Unable to get game stats:  ' . $newgames->GetMessage());
  echo 'Found ' . $newgames->NumRecords() . " games to get stats for.\n\n";
  if($newgames->NumRecords()) {
    // get a cookie for 1980-01-01 birthdate so mature games still get specs
    $c = curl_init();
    curl_setopt($c, CURLOPT_COOKIEJAR, dirname(__FILE__) . '/agecookie.txt');
    curl_setopt($c, CURLOPT_URL, 'http://store.steampowered.com/agecheck/app/57740/');
    curl_setopt($c, CURLOPT_POST, true);
    curl_setopt($c, CURLOPT_POSTFIELDS, 'snr=1_agecheck_agecheck__age-gate&ageDay=1&ageMonth=January&ageYear=1980');
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($c, CURLOPT_USERAGENT, 'SteamPressure');
    curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($c, CURLOPT_TIMEOUT, 30);
    curl_setopt($c, CURLOPT_HEADER, false);
    $response = curl_exec($c);
    $code = curl_getinfo($c, CURLINFO_HTTP_CODE);
    curl_close($c);
    if($code != 200 && $code != 302)
      die('Unexpected response code ' . $code . " when setting age cookie -- aborting.\n");
  }
  while($newgame = $newgames->NextRecord()) {
    echo $newgame->id . ' - ' . html_entity_decode($newgame->name) . ' . . . ';
    $c = curl_init();
    curl_setopt($c, CURLOPT_COOKIEFILE, dirname(__FILE__) . '/agecookie.txt');
    curl_setopt($c, CURLOPT_URL, STORE_URL . $newgame->id);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($c, CURLOPT_USERAGENT, 'SteamPressure');
    curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($c, CURLOPT_TIMEOUT, 30);
    curl_setopt($c, CURLOPT_HEADER, false);
    curl_setopt($c, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($c, CURLOPT_MAXREDIRS, 5);
    $response = curl_exec($c);
    $code = curl_getinfo($c, CURLINFO_HTTP_CODE);
    $lasturl = curl_getinfo($c, CURLINFO_EFFECTIVE_URL);
    curl_close($c);
    if($code != 200) {
      echo 'skipping due to unexpected response code ' . $code . "\n";
      continue;
    }
    if($lasturl != STORE_URL . $newgame->id) {
      $redirid = trim(substr($lasturl, strlen(STORE_URL)), '/');
      if($redirid) {
        echo 'redirected to game id ' . $redirid . ' . . . ';
        $chk = $db->Get('select id from games where id=\'' . addslashes($redirid) . '\'');
        if($chk->IsError()) {
          echo "Error checking for redirect game:\n" . $chk->GetMessage() . "\n";
          continue; 
        }
        if($chk->NumRecords()) {
          echo "handled by base game.\n";
          $db->Change('update games set specs=\'0\' where id=\'' . $newgame->id . '\'');
          continue;
        }
      } else {
        echo "redirected nowhere.\n";
        $db->Change('update games set specs=\'0\' where id=\'' . $newgame->id . '\'');
        continue;
      }
    }
    $spec = 0;
    for($pos = strpos($response, HTML_SPECS); $pos !== false; $pos = strpos($response, HTML_SPECS, $pos))
      if(false !== $pos = strpos($response, HTML_IMG_START, $pos)) {
        $epos = strpos($response, HTML_IMG_END, $pos);
        switch(substr($response, $pos + strlen(HTML_IMG_START), $epos - $pos - strlen(HTML_IMG_START))) {
          case 'coop':
            if(false !== $pos = strpos($response, HTML_NAME_START, $pos)) {
              $epos = strpos($response, HTML_NAME_END, $pos);
              if(strpos(substr($response, $pos + strlen(HTML_NAME_START), $epos - $pos - strlen(HTML_NAME_START)), 'Local') === false)
                $spec |= GAME_SPEC_COOP;
            }
            break;
          case 'multiPlayer':
            $spec |= GAME_SPEC_MULTI;
            break;
          case 'achievements':
            $spec |= GAME_SPEC_ACHIEVEMENTS;
            break;
          case 'leaderboards':
            $spec |= GAME_SPEC_LEADERBOARDS;
            break;
        }
      }
    $db->Change('update games set specs=\'' . $spec . '\' where id=\'' . $newgame->id . '\'');
    echo 'updated:  spec = ' . str_pad(decbin($spec), 4, '0', STR_PAD_LEFT) . "\n";
  }
  echo "\nFinished in " . (microtime(true) - $start) . " seconds.\n"
?>
