<?php
  define('MAX_GAMES', 128);
  define('RECENT', 7776000);
  $start = microtime(true);
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  $games = $db->Get('select user, game from usergames left join users on users.id=usergames.user where lastpage>\'' . (time() - RECENT) . '\' and calc<' . (time() - spUser::RECHK_GAMES) . ' order by owned, user limit ' . MAX_GAMES);
  if($games->IsError())
    die('Unable to get games to recalculate pressures for:  ' . $games->GetMessage() . "\n");
  echo 'Found ' . $games->NumRecords() . " games to recalculate pressures for.\n\n";
  $thisuser = false;
  $friends = 0;
  while($game = $games->NextRecord()) {
    if($game->user != $thisuser) {
      $thisuser = $game->user;
      echo "User #" . $game->user . ":\n";
      $friends = $db->Get('select friend from friends left join users on users.id=friends.friend where user=\'' . addslashes($thisuser) . '\' and privacy=\'public\'');
      if($friends->IsError())
        die('Unable to count friends:  ' . $friends->GetMessage() . "\n");
      $friends = $friends->NumRecords();
    }
    echo "\tGame #" . $game->game . ' . . . ';
    if(!$friends) {
      echo "skipped due to no friends.\n";
      continue;
    }
    $pressure = $db->Get('select u.user from usergames as u inner join friends as f on f.friend=u.user and f.user=\'' . addslashes($thisuser) . '\' where owned=\'yes\' and u.game=\'' . addslashes($game->game) . '\'');
    if($pressure->IsError())
      die('Unable to check for friends who own it:  ' . $pressure->GetMessage() . "\n");
    echo $pressure->NumRecords() . ' of ' . $friends . " own it\n";
    $db->Change('update usergames set pressure=\'' . (100 * $pressure->NumRecords() / $friends) . '\', calc=\'' . time() . '\' where user=\'' . addslashes($game->user) . '\' and game=\'' . addslashes($game->game) . '\'');
  }
  echo "\nFinished in " . (microtime(true) - $start) . " seconds.\n"
?>
