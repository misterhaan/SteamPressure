<?php
  define('MAX_USERS', 3);
  define('RECENT', 7776000);
  $start = microtime(true);
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  //$users = $db->Get('select u.id from users as u left join friends as uf on u.id=uf.friend left join users as f on uf.user=f.id where u.privacy=\'public\' and (u.lastpage>\'' . (time() - RECENT) . '\' or f.lastpage>\'' . (time() - RECENT) . '\') and u.gameschk is null group by u.id order by u.lastpage desc limit ' . MAX_USERS);
  $users = $db->Get('select id from users where privacy=\'public\' and gameschk is null order by lastpage limit ' . MAX_USERS);
  if($users->IsError())
    die('Unable to get users to get games for:  ' . $users->GetMessage() . "\n");
  echo 'Found ' . $users->NumRecords() . " users to get games for.\n\n";
  while($user = $users->NextRecord()) {
    echo 'User #' . $user->id . ' . . . ';
    if(spUser::UpdateGames($db, $user->id, null)) {
      $games = $db->Get('select game from usergames where user=\'' . addslashes($user->id) . '\' and owned=\'yes\'');
      if($games->IsError()) {
        echo 'Error reading games:  ' . $games->GetMessage() . "\n";
        continue;
      }
      echo $games->NumRecords() . ' games . . . ';
      $reverseFriends = $db->Get('select user from friends where friend=\'' . addslashes($user->id) . '\'');
      if($reverseFriends->IsError()) {
        echo 'Error reading reverse friends:  ' . $games->GetMessage() . "\n";
        continue;
      }
      echo $reverseFriends->NumRecords() . " reverse friends.\n";
      $ins = array();
      while($rfriend = $reverseFriends->NextRecord()) {
        $q = addslashes($rfriend->user) . '\', \'';
        while($game = $games->NextRecord()) {
          $ins[] = $q . addslashes($game->game) . '\', \'no';
        }
      }
      $db->Put('insert ignore into usergames (user, game, owned) values (\'' . implode('\'), (\'', $ins) . '\')');
      $db->Change('update users set gameschk=\'' . time() . '\' where id=\'' . addslashes($user->id) . '\'');
    } else
      echo "could not retrieve game list.\n";
  }
  echo "\nFinished in " . (microtime(true) - $start) . " seconds.\n"
?>
