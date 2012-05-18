<?php
  define('MAX_USERS', 8);
  define('MAX_GAMES', 128);
  define('RECENT', 7776000);
  $start = microtime(true);
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  $users = $db->Get('select user, min(calc) as oldest, count(1) as count from usergames left join users on users.id=usergames.user where lastpage>\'' . (time() - RECENT) . '\' and calc<' . (time() - spUser::RECHK_GAMES) . ' group by user order by oldest limit ' . MAX_USERS);
  if($users->IsError())
    die('Unable to get users with games to recalculate pressures for:  ' . $users->GetMessage() . "\n");
  echo 'Found ' . ($users->NumRecords() == MAX_USERS ? 'at least ' : '') . $users->NumRecords() . " user(s) with games to recalculate pressures for.\n\n";
  $gamecount = 0;
  while($gamecount < MAX_GAMES && $user = $users->NextRecord()) {
    echo 'User #' . $user->user . ' (' . $user->count . ' old pressures since ' . date('Y-m-d', $user->oldest) . "):\n";
    $friends = $db->Get('select sum(weight) as weight from friends left join users on users.id=friends.friend where user=\'' . addslashes($user->user) . '\' and privacy=\'public\' and weight>0');
    if($friends->IsError())
      die('Unable to count friends:  ' . $friends->GetMessage() . "\n");
    $friends = $friends->NextRecord();
    $friends = $friends->weight;
    $games = $db->Get('select game from usergames where user=\'' . addslashes($user->user) . '\' and calc<' . (time() - spUser::RECHK_GAMES) . ' order by calc');
    while($gamecount < MAX_GAMES && $game = $games->NextRecord()) {
      echo "\tGame #" . $game->game . ' . . . ';
      if($friends) {
        $pressure = $db->Get('select sum(weight) as weight from usergames as u inner join friends as f on f.friend=u.user and f.user=\'' . addslashes($user->user) . '\' where owned=\'yes\' and u.game=\'' . addslashes($game->game) . '\'');
        if($pressure->IsError())
          die('Unable to check for friends who own it:  ' . $pressure->GetMessage() . "\n");
        $pressure = $pressure->NextRecord();
        $pressure = $pressure->weight;
      } else
        $pressure = 0;
      echo $pressure . ' of ' . $friends . " own it\n";
      $db->Change('update usergames set pressure=\'' . ($friends ? 100 * $pressure / $friends : 0) . '\', calc=\'' . time() . '\' where user=\'' . addslashes($user->user) . '\' and game=\'' . addslashes($game->game) . '\'');
      $gamecount ++;
    }
  }
  echo "\nFinished in " . (microtime(true) - $start) . "seconds.\n";
?>
