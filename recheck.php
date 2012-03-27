<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  if(isset($_GET['json'])) {
    header('Content-Type: application/json; charset=utf-8');
    if(!$user->Valid)
      die(json_encode(array('success' => false, 'reason' => 'not logged in')));
    if(!isset($_GET['type']))
      die(json_encode(array('success' => false, 'reason' => 'nothing to recheck')));
    switch($_GET['type']) {
      case 'user':
        $re = 'update users set userchk=null where id=\'' . addslashes($user->ID) . '\'';
        if(false !== $db->Change($re))
          if($data = $user->GetData($db, $user->ID))
            die(json_encode(array('success' => true, 'text' => 'User information last checked just now')));
          else
            die(json_encode(array('success' => false, 'reason' => 'Unable to update user data')));
        else
          die(json_encode(array('success' => false, 'reason' => 'Unable to reset user data check date')));
        break;
      case 'friends':
        $user->data->friendschk = null;
        if($user->GetFriends())
          die(json_encode(array('success' => true, 'text' => 'Friend list last checked just now')));
        else
          die(json_encode(array('success' => false, 'reason' => 'Unable to update friend list')));
        break;
      case 'games':
        $re = 'update users set gameschk=null where id=\'' . addslashes($user->ID) . '\'';
        if(false !== $db->Change($re))
          die(json_encode(array('success' => true, 'text' => 'Game list currently being checked')));
        else
          die(json_encode(array('success' => false, 'reason' => 'Unable to reset game list check date')));
        break;
      case 'friend':
        if(!isset($_GET['id']))
          die(json_encode(array('success' => false, 'reason' => 'Missing ID of player to check')));
        if(!($data = spUser::GetData($db, $_GET['id'])))
          die(json_encode(array('success' => false, 'reason' => 'Player not found')));
        $re = 'update users set gameschk=null where id=\'' . addslashes($_GET['id']) . '\'';
        if(false !== $db->Change($re))
          die(json_encode(array('success' => true, 'text' => 'Currently being checked')));
        else
          die(json_encode(array('success' => false, 'reason' => 'Unable to reset game list check date')));
        break;
    }
    die(json_encode(array('success' => false, 'reason' => 'Nothing to recheck')));
  }

  if(!isset($_GET['type']))
    $page->Show404();
  switch($_GET['type']) {
    case 'user':
      $re = 'update users set userchk=null where id=\'' . addslashes($user->ID) . '\'';
      if(false !== $db->Change($re, 'Error resetting user data check date'))
        GoBack();
      break;
    case 'friends':
      $user->data->friendschk = null;
      if($user->GetFriends())
        GoBack();
      break;
    case 'games':
      $re = 'update users set gameschk=null where id=\'' . addslashes($user->ID) . '\'';
      if(false !== $db->Change($re, 'Error resetting game list check date'))
        GoBack();
      break;
    case 'friend':
      if(!isset($_GET['id']))
        $page->Error('Missing ID of player to check');
      else if(!($data = spUser::GetData($db, $_GET['id'])))
        $page->Error('Player not found');
      else
      if(false !== $db->Change('update users set gameschk=null where id=\'' . addslashes($_GET['id']) . '\'', 'Error resetting game list check date'))
        GoBack();
      break;
  }
  $page->Start('Recheck Error');
  $page->End();

  function GoBack() {
    if(substr($_SERVER['HTTP_REFERER'], 0, 7 + strlen($_SERVER['HTTP_HOST'])) == 'http://' . $_SERVER['HTTP_HOST'])
      header('Location: ' . $_SERVER['HTTP_REFERER']);
    else
      header('Location: http://' . $_SERVER['HTTP_HOST'] . '/');
    die;
  }
?>
