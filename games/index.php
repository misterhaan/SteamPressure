<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  $page->Start('Games', $user->Name . '’s Games', true);
  if($user->data->gameschk) {
?>
      <ul class=info>
<?php
    if($user->data->gameschk) {
?>
        <li class=age>Your game list was last updated <?=auText::HowLongAgo($user->data->gameschk); ?> ago.&nbsp; <a href="/recheck.php?type=games">Check now</a></li>
<?php
    } else {
?>
        <li class=age>Your game list is currently being checked</li>
<?php
    }
    if(isset($_GET['zoom']))
      switch($_GET['zoom']) {
        case 'yours':
?>
        <li class=yours>Showing just your games.&nbsp; <a href="/games/">Also show friends’ games</a></li>
<?php
          break;
        case 'friends':
?>
        <li class=friends>Showing just friends’ games.&nbsp; <a href="/games/">Also show your games</a></li>
<?php
          break;
        default:
          unset($_GET['zoom']);
      }
?>
      </ul>

<?php
  } else {
?>
      <p>
        We are currently looking up your list of games.&nbsp; Please try again
        in a few minutes for your full list.
      </p>

<?php
  }
  if(!isset($_GET['zoom'])) {
?>
      <div class=gamelists>
        <div class=games>
<?php
  } else {
    $page->Heading($_GET['zoom'] == 'friends' ? 'Friends’ Games' : 'Your Games');
?>
        <div class="games flow">
<?php
  }
  if(!isset($_GET['zoom']) || $_GET['zoom'] == 'yours') {
    if(!isset($_GET['zoom']))
      $page->Heading('<a href="yours" title="Show only your games across the whole page">Your Games</a>');
    if($games = $db->Get('select id, name, logo, specs, pressure from usergames left join games on games.id=usergames.game where user=\'' . addslashes($user->ID) . '\' and owned=\'yes\' and (specs is null or specs>0) order by pressure desc, name', 'Error looking up your games', 'We don’t know about any of your games yet.&nbsp; Try again in a few minutes.'))
      while($game = $games->NextRecord())
        $page->ShowGame($game->id, $game->name, $game->logo, $game->specs, $game->pressure);
  }
  if(!isset($_GET['zoom'])) {
?>
        </div>
        <div class=games>
<?php
  }
  if(!isset($_GET['zoom']) || $_GET['zoom'] == 'friends') {
    if(!isset($_GET['zoom']))
      $page->Heading('<a href="friends" title="Show only your friends’ games across the whole page">Friends’ Games</a>');
    if($games = $db->Get('select id, name, logo, specs, pressure from usergames left join games on games.id=usergames.game where user=\'' . addslashes($user->ID) . '\' and owned=\'no\' and pressure>0 and (specs is null or specs>0) order by pressure desc, name', 'Error looking up your friends’ games', 'You have all the games your friends have or we don’t know about all of your friends’ games yet.&nbsp; Try again in a few minutes.'))
      while($game = $games->NextRecord())
        $page->ShowGame($game->id, $game->name, $game->logo, $game->specs, $game->pressure);
  }
?>
        </div>
<?php
  if(!isset($_GET['zoom'])) {
?>
      </div>
<?php
  }
  $page->End();
?>
