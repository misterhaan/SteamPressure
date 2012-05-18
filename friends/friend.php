<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  // redirect to nice URL if not already there
  if(isset($_GET['id']) && strpos($_SERVER['REQUEST_URI'], '.php') !== false) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $_GET['id']);
    die;
  }
  // redirect to list if no user specified
  if(!isset($_GET['id']) || false === $u = spUser::GetData($db, $_GET['id'])) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));
    die;
  }
  // redirect to games page if looking up self
  if($u->id == $user->ID) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . '/games/');
    die;
  }
  $page->Start($u->name, '<img class=avatar src="' . $u->avatar . '"> ' . $u->name, true);
?>
      <ul class=info>
        <li class=steam><a href="http://steamcommunity.com/<?=$u->custom ? 'id/' . $u->custom : 'profiles/' . $u->id; ?>"><?=$u->name; ?>’s Steam profile</a></li>
<?php
  if($u->privacy != 'public') {
?>
        <li class=private>No information on <?=$u->name; ?> due to non-public Steam profile</li>
      </ul>
<?php
    $page->End();
    die;
  }
?>
<?php
  if($u->gameschk) {
?>
        <li class=age>Last updated <?=auText::HowLongAgo($u->gameschk); ?> ago&nbsp; <a href="/recheck.php?type=friend&id=<?=$u->id; ?>">Check now</a></li>
<?php
  } else {
?>
        <li class=age>Game data currently updating</li>
<?php
  }
  if($friend = $db->GetRecord('select weight from friends where user=\'' . addslashes($user->ID) . '\' and friend=\'' . addslashes($u->id) . '\'', '', '')) {
    // TODO:  get an icon for weight / importance
?>
        <li class=owned>You and <?=$u->name; ?> are friends on Steam</li>
        <li class=weight><?=$friend->weight ? 'Counts as ' . $friend->weight : 'Does not count'; ?> when calculating SteamPressures&nbsp; <a href="/friends/<?=$u->id; ?>/weight">Change</a></li>
<?php
  }
?>
        <li class=coop><a href="/party/?players=<?=$user->ID; ?>/<?=$u->id; ?>">Start a party with you and <?=$u->name; ?></a></li>
      </ul>

    <div class=gamelists>
    <div class=games>
<?php
  // show games in common
  $page->Heading('Both');
  $games = 'select id, name, logo, specs from usergames as f left join games on games.id=f.game left join usergames as u on f.game=u.game and u.user=\'' . addslashes($user->ID) . '\' where f.user=\'' . addslashes($u->id) . '\' and f.owned=\'yes\' and u.owned=\'yes\' and (specs is null or specs>0) order by name';
  if($games = $db->Get($games, 'Error looking up games in common with ' . $u->name, 'You and ' . $u->name . ' have no games in common'))
    while($game = $games->NextRecord())
      $page->ShowGame($game->id, $game->name, $game->logo, $game->specs);
?>
    </div><div class=games>
<?php
  // show friend's games user doesn't have with pressures
  $page->Heading('Just ' . $u->name);
  $games = 'select id, name, logo, specs, u.pressure from usergames as f left join games on games.id=f.game left join usergames as u on f.game=u.game and u.user=\'' . addslashes($user->ID) . '\' where f.user=\'' . addslashes($u->id) . '\' and f.owned=\'yes\' and (u.owned is null or u.owned=\'no\') and (specs is null or specs>0) order by u.pressure desc, name';
  if($games = $db->Get($games, 'Error looking up games with pressure from ' . $u->name, $u->name . ' isn’t pressuring you to get any games'))
    while($game = $games->NextRecord())
      $page->ShowGame($game->id, $game->name, $game->logo, $game->specs, $game->pressure);
?>
    </div><div class=games>
<?php
  // show user's games friend doesn't have
  $page->Heading('Just You');
  $games = 'select id, name, logo, specs from usergames as u left join games on games.id=u.game left join usergames as f on u.game=f.game and f.user=\'' . addslashes($u->id) . '\' where u.user=\'' . addslashes($user->ID) . '\' and u.owned=\'yes\' and (f.owned is null or f.owned=\'no\') and (specs is null or specs>0) order by name';
  if($games = $db->Get($games, 'Error looking up games with pressure from ' . $u->name, $u->name . ' isn’t pressuring you to get any games'))
    while($game = $games->NextRecord())
      $page->ShowGame($game->id, $game->name, $game->logo, $game->specs);
?>
    </div>
    </div>
<?php
  $page->End();
?>
