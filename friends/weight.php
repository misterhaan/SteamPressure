<?php
  // TODO:  support ajax calls
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  // redirect to nice URL if not already there
  if(isset($_GET['id']) && strpos($_SERVER['REQUEST_URI'], '.php') !== false) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $_GET['id'] . '/weight');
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

  if($friend = $db->GetRecord('select weight from friends where user=\'' . addslashes($user->ID) . '\' and friend=\'' . addslashes($u->id) . '\'', 'Error looking up friendship information', 'No friendship information found — only friends are used in Steam pressure calculations')) {
    $weight = new auForm('weight', $_SERVER['REQUEST_URI']);
    $weight->Add(new auFormInteger('weight', 'Count as', 'Default value is one — go higher for someone you play with often or zero for someone you will not play with', true, $friend->weight, 3, 3, 0, 255));
    $weight->Add(new auFormButtons('Save', '', '', '/friends/' . $u->id));
    if($weight->CheckInput(true)) {
      // TODO:  save weight
      $new = 'update friends set weight=' . +$_POST['weight'] . ' where user=\'' . addslashes($user->ID) . '\' and friend=\'' . addslashes($u->id) . '\'';
      if(false !== $db->Change($new, 'Error changing importance')) {
        header('Location: http://' . $_SERVER['HTTP_HOST'] . '/friends/' . $u->id);
        die;
      }
    }
    $page->Start('Set Importance for ' . $u->name);
?>
      <p>
        You’re probably more likely to play games with some friends than others.&nbsp;
        If this is one of those friends, you can choose a higher value here so
        SteamPressure will count <?=$u->name; ?> double, triple, etc. when
        calculating pressure of your friends owning games.&nbsp; If this is one
        of the others, leave the value at one or even set it to zero if you
        don’t care what games <?=$u->name; ?> has.
      </p>
<?php
    $weight->WriteHTML(true);
    $page->End();
  } else {
    // TODO:  handle friend data not found
  }
?>
