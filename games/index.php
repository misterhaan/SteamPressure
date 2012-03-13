<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  $page->Start('Games', $user->Name . '’s Games', true);
  if($user->data->gameschk) {
?>
      <ul class=info>
        <li class=age>Your game list was last updated <?=auText::HowLongAgo($user->data->gameschk); ?> ago.</li>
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
?>
      <div class=gamelists>
        <div class=games>
<?php
  $page->Heading('Your Games');
  if($games = $db->Get('select id, name, logo, specs, pressure from usergames left join games on games.id=usergames.game where user=\'' . addslashes($user->ID) . '\' and owned=\'yes\' and (specs is null or specs>0) order by pressure desc, name', 'Error looking up your games', 'We don’t know about any of your games yet.&nbsp; Try again in a few minutes.'))
    while($game = $games->NextRecord())
      $page->ShowGame($game->id, $game->name, $game->logo, $game->specs, $game->pressure);
?>
        </div>
        <div class=games>
<?php
  $page->Heading('Friends’ Games');
  if($games = $db->Get('select id, name, logo, specs, pressure from usergames left join games on games.id=usergames.game where user=\'' . addslashes($user->ID) . '\' and owned=\'no\' and pressure>0 and (specs is null or specs>0) order by pressure desc, name', 'Error looking up your friends’ games', 'You have all the games your friends have or we don’t know about all of your friends’ games yet.&nbsp; Try again in a few minutes.'))
    while($game = $games->NextRecord())
      $page->ShowGame($game->id, $game->name, $game->logo, $game->specs, $game->pressure);
?>
        </div>
      </div>
<?php
  $page->End();
?>
