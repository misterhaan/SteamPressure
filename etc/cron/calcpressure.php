<?php
  define('MAX_GAMES', 128);
  $start = microtime(true);
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  $games = $db->Get('select usergames.user, game from usergames left join users on users.id=usergames.user left join friends on friends.user=users.id where lastpage is not null and calc is null and friends.friend is not null group by usergames.user, game order by owned, usergames.user limit ' . MAX_GAMES);
  if($games->IsError())
    die('Unable to get games to calculate pressures for:  ' . $games->GetMessage() . "\n");
  echo 'Found ' . $games->NumRecords() . " games to calculate pressures for.\n\n";
  $thisuser = false;
  $friends = 0;
  $allfriendsready = false;
  while($game = $games->NextRecord()) {
    if($game->user != $thisuser) {
      $thisuser = $game->user;
      echo "User #" . $game->user . ":\n";
      $friends = $db->Get('select count(1) as total, sum(weight) as weight, count(gameschk) as ready from friends left join users on users.id=friends.friend where user=\'' . addslashes($thisuser) . '\' and privacy=\'public\' and weight>0');
      if($friends->IsError())
        die('Unable to count friends:  ' . $friends->GetMessage() . "\n");
      $friends = $friends->NextRecord();
      $allfriendsready = $friends->total == $friends->ready;
      $friends = $friends->weight;
    }
    echo "\tGame #" . $game->game . ' . . . ';
    if(!$friends) {
      echo "no friends.\n";
      $db->Change('update usergames set pressure=\'0\', calc=\'' . time() . '\' where user=\'' . addslashes($game->user) . '\' and game=\'' . addslashes($game->game) . '\'');
      continue;
    }
    if(!$allfriendsready) {
      echo "skipped due to friends' games not all loaded.\n";
      continue;
    }
    $pressure = $db->Get('select sum(f.weight) as weight from usergames as u inner join friends as f on f.friend=u.user and f.user=\'' . addslashes($thisuser) . '\' where owned=\'yes\' and u.game=\'' . addslashes($game->game) . '\'');
    if($pressure->IsError())
      die('Unable to check for friends who own it:  ' . $pressure->GetMessage() . "\n");
    $pressure = $pressure->NextRecord();
    $pressure = $pressure->weight;
    echo $pressure . ' of ' . $friends . " own it\n";
    $db->Change('update usergames set pressure=\'' . (100 * $pressure / $friends) . '\', calc=\'' . time() . '\' where user=\'' . addslashes($game->user) . '\' and game=\'' . addslashes($game->game) . '\'');
  }
  echo "\nFinished in " . (microtime(true) - $start) . " seconds.\n"
?>
