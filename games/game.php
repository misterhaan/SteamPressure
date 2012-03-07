<?php
  define('HEADER_IMAGE', 'http://cdn.steampowered.com/v/gfx/apps/GAMEID/header.jpg');
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  // redirect to nice URL if not already there
  if(isset($_GET['id']) && strpos($_SERVER['REQUEST_URI'], '.php') !== false) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $_GET['id']);
    die;
  }
  // redirect to games list if game not found
  if(!isset($_GET['id']) || false === $game = $db->GetRecord('select id, name, specs, owned, pressure from games left join usergames on usergames.game=games.id and usergames.user=\'' . addslashes($user->ID) . '\' where id=\'' . addslashes($_GET['id']) . '\'')) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));
    die;
  }
  $page->Start($game->name, '<img src="' . str_replace('GAMEID', $game->id, HEADER_IMAGE) . '" alt="' . $game->name . '">');
?>
     <ul class=info>
        <li class=steam><a href="http://store.steampowered.com/app/<?=$game->id; ?>/"><?=$game->name; ?> in the Steam store</a></li>
<?php
  if($game->specs & GAME_SPEC_COOP) {
?>
        <li class=coop>Includes cooperative multiplayer</li>
<?php
  }
  if($game->specs & GAME_SPEC_MULTI) {
?>
        <li class=multi>Includes multiplayer</li>
<?php
  }
  if($game->specs & GAME_SPEC_ACHIEVEMENTS) {
?>
        <li class=achievements>Includes Steam achievements</li>
<?php
  }
  if($game->specs & GAME_SPEC_LEADERBOARDS) {
?>
        <li class=leaderboards>Includes Steam leaderboards</li>
<?php
  }
  if($game->owned == 'yes') {
?>
        <li class=owned>You own this game</li>
<?php
  }
?>
     </ul>
<?php
  $page->Heading('Friends with ' . $game->name);
  if($friends = $db->Get('select id, name, avatar from usergames inner join friends on friends.friend=usergames.user and friends.user=\'' . addslashes($user->ID) . '\' left join users on users.id=friends.friend where owned=\'yes\' and game=\'' . addslashes($game->id) . '\' order by weight, name', 'Error checking for friends who have this game', 'None of your friends have this game')) {
?>
    <p><?=round($game->pressure, 0); ?>% of your friends:</p>
    <ul class=friends>
<?php
    while($friend = $friends->NextRecord()) {
?>
      <li><a href="/friends/<?=$friend->id; ?>"><img class=avatar src="<?=$friend->avatar; ?>"> <?=$friend->name; ?></a></li>
<?php
    }
?>
    </ul>
<?php
  }
  $page->End();
?>
