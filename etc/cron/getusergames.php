<?php
  define('MAX_USERS', 3);
  $start = microtime(true);
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  $users = $db->Get('select id from users left join friends on users.id=friends.user where privacy=\'public\' and gameschk is null group by id order by friends.friend desc');
  if($users->IsError())
    die('Unable to get users to get games for:  ' . $users->GetMessage() . "\n");
  echo 'Found ' . $users->NumRecords() . " users to get games for.\n\n";
  while($user = $users->NextRecord()) {
    echo 'User #' . $user->id . ' . . . ';
    spUser::UpdateGames($db, $user->id, null);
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
  }
  echo "\nFinished in " . (microtime(true) - $start) . " seconds.\n"
?>
