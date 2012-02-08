<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  // DO:  make sure somebody's logged in (maybe the page object can handle that)
  $page->Start($user->Name . '’s Friends');
  if($user->data->friendschk) {
?>
      <ul class=info>
        <li class=age>Your friend list was last updated <?=auText::HowLongAgo($user->data->friendschk); ?> ago</li>
      </ul>
<?php
  } else {
?>
      <p>
        We are currently looking up your list of friends.&nbsp; Please try again
        in a few minutes for your full list.
      </p>
<?php
  }
  if($friends = $user->GetFriends('weight, privacy, id, avatar, name')) {
?>
      <ul class=friends>
<?php
    $privatefriends = array();
    while($friend = $friends->NextRecord())
      if($friend->privacy == 'public') {
?>
        <li<?=$friend->weight ? '' : ' class=weightless'; ?>><a href=<?=$friend->id; ?>><img class=avatar src="<?=$friend->avatar; ?>"> <?=$friend->name; ?></a></li>
<?php
      } else
        $privatefriends[] = $friend;
    foreach($privatefriends as $friend) {
?>
        <li class=private title="This friend’s profile is not public so SteamPressure can’t see what games this friend has"><span><img class=avatar src="<?=$friend->avatar; ?>"> <?=$friend->name; ?></span></li>
<?php
    }
?>
      </ul>
<?php
  }
  $page->End();
?>
