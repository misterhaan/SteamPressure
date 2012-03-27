<?php
  define('MAX_PLAYERS', 8);

  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  if(isset($_POST['submit'])) {
    switch($_POST['submit']) {
      case 'Add':
        if(isset($_POST['newplayer'])) {
          // entered a numeric ID
          if(is_numeric($_POST['newplayer']))
            AddPlayerByID($db, $page, +$_POST['newplayer']);
          // entered a numeric ID profile URL
          else if(substr($_POST['newplayer'], 0, 35) == 'http://steamcommunity.com/profiles/') {
            $id = substr($_POST['newplayer'], 35);
            $id = explode('?', $id);
            $id = explode('/', $id[0]);
            AddPlayerByID($db, $page, +$id[0]);
          // entered a custom profile URL
          } else if(substr($_POST['newplayer'], 0, 29) == 'http://steamcommunity.com/id/') {
            $custom = substr($_POST['newplayer'], 29);
            $custom = explode('?', $custom);
            $custom = explode('/', $custom[0]);
            AddPlayerByID($db, $page, $custom[0]);
          } else {
            if($user->Valid) {
              if(htmlspecialchars($_POST['newplayer']) == $user->Name)
                AddPlayerByID($db, $page, $user->ID);
              else if($friends = $db->Get('select id from users inner join friends on friends.friend=users.id and friends.user=\'' . $user->ID . '\' where name=\'' . addslashes($_POST['newplayer']) . '\'', 'Error checking friends')) {
                // matches exactly one friend nickname, so save their id to be added below.
                if($friends->NumRecords() == 1) {
                  $friends = $friends->NextRecord();
                  AddPlayerByID($db, $page, $friends->id);
                }
                // TODO:  handle more than one friend match?
              }
            }
            AddPlayerByID($db, $page, $_POST['newplayer']);
          }
        }
        break;
      case 'Remove':
        if(isset($_POST['players']) && $_POST['players']) {
          $players = explode('/', $_POST['players']);
          if(false !== $p = array_search($_POST['remove'], $players)) {
            unset($players[$p]);
            header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '?players=' . implode('/', $players));
            die;
          }
          $page->Error('Unable to remove player #' . htmlspecialchars($_POST['remove']) . ' — not in the list');
        }
        break;
    }
  }
  $page->Start('Party');

  $players = array();
  if(!isset($_GET['players']) && $user->Valid) {
    $userplayer->id = $user->ID;
    $userplayer->avatar = $user->GetAvatarUrl(24);
    $userplayer->name = $user->Name;
    $userplayer->gameschk = $user->data->gameschk;
    $players[] = $userplayer;
  }
  if(isset($_GET['players']) && $_GET['players']) {
    $pids = explode('/', $_GET['players']);
    foreach($pids as $p) {
      $player = 'select id, avatar, name, gameschk from users where id=\'' . addslashes($p) . '\'';
      if($player = $db->GetRecord($player, 'Error looking up user #' . htmlspecialchars($p, ENT_COMPAT, _CHARSET), 'User #' . htmlspecialchars($p, ENT_COMPAT, _CHARSET) . ' not found', true))
        $players[] = $player;
    }
  }
  if(!count($players))
    $page->Info('This party has no players!&nbsp; You can add some below.');
?>
      <div id=players>
<?php
  foreach($players as $player) {
?>
        <table class=player>
          <tr><td class=avatar rowspan=2><a href="/friends/<?=$player->id; ?>"><img class=avatar src="<?=$player->avatar; ?>"></a></td><td><a href="/friends/<?=$player->id; ?>"><?=$player->name; ?></a></td><td class=remove><form method=post><input type=hidden name=players value=<?=GetIdList($players); ?>><input type=hidden name=remove value=<?=$player->id; ?>><input type=submit name=submit value=Remove></form></td></tr>
          <tr><td class=age colspan=2><?=$player->gameschk ? auText::HowLongAgo($player->gameschk) . ' ago' . ($user->Valid ? ' <a href="/recheck.php?type=friend&id=' . $player->id . '">Update</a>' : '') : 'Currently being checked'; ?></td></tr>
        </table>
<?php
  }
?>
      </div>

      <form id=addplayer method=post>
        <input type=hidden name=players value=<?=GetIdList($players); ?>>
        <input type=text id=newplayer name=newplayer>
        <input type=submit name=submit value=Add>
      </form>

<?php
  // TODO:  show some help for how to enter players
  $page->GameFilters(3, false);
  $page->Heading('Games', 'partygames');
?>
      <div class="games flow">
<?php
  if(count($players)) {
    $games = 'select id, name, logo, specs from usergames as p0 inner join games on games.id=p0.game';
    for($p = 1; $p < count($players); $p++)
      $games .= ' inner join usergames as p' . $p . ' on games.id=p' . $p . '.game and p' . $p . '.user=\'' . addslashes($players[$p]->id) . '\' and p' . $p . '.owned=\'yes\'';
    $games .= ' where p0.user=\'' . addslashes($players[0]->id) . '\' and p0.owned=\'yes\' and (specs is null or specs&3) order by name';
    if($games = $db->Get($games, 'Error looking up games in common', 'No games match the criteria'))
      while($game = $games->NextRecord())
        $page->ShowGame($game->id, $game->name, $game->logo, $game->specs);
  }
?>
      </div>
      <br class=clear>
<?php
  $page->End();

  /**
   * Adds the player with the specified ID to the party.
   * @param string $id Numeric Steam ID of the player to add.
   */
  function AddPlayerByID(&$db, &$page, $id) {
    if(is_numeric($id) && isset($_POST['players']) && strpos('/' . $_POST['players'] . '/', '/' . $id . '/') !== false)
      $page->Info('Player #' . +$id . ' is already in the party');
    else if($player = spUser::GetData($db, $id)) {
      if($player->privacy != 'public')
        $page->Error('Only players with public profiles can be added, and ' . $player->name . '’s profile is ' . $player->privacy);
      else if(!is_numeric($id) && isset($_POST['players']) && strpos('/' . $_POST['players'] . '/', '/' . $player->id . '/') !== false)
        $page->Info('Player ' . htmlspecialchars($id) . ' is already in the party');
      else {
        if(isset($_POST['players']) && $_POST['players'])
          header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '?players=' . $_POST['players'] . '/' . $player->id);
        else
          header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '?players=' . $player->id);
        die;
      }
    } else
      $page->Error('Could not find player ' . htmlspecialchars($id) . ' on Steam');
  }

  /**
   * Gets the list of player IDs from an array of player objects.
   * @param array $players Array of player objects.
   */
  function GetIdList($players) {
    $ids = array();
    foreach($players as $player)
      $ids[] = $player->id;
    return implode('/', $ids);
  }
?>