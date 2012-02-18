<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  $page->Start('SteamPressure', '<img src="/images/steampressure-full.png" alt="SteamPressure">');
  if(!$user->Valid) {
?>
      <p>
        SteamPressure is all about online gaming with your Steam friends.&nbsp;
        It’s easier to do that when you have the same games, so SteamPressure
        shows you which games you have in common with a friend.&nbsp; Just make
        sure your Steam profiles are set to public so SteamPressure can find out
        who your friends are and which games each of you have.
      </p><p>
        SteamPressure also makes it easy to find out which games the most of
        your friends have, so you can quickly find the right games to buy if you
        want more games in common with your friends.&nbsp; Sign in through Steam
        now to get started!
      </p>
      <a id="bodylogin" href="<?=$user->GetLoginUrl(); ?>"><img alt="Sign in through Steam" src="http://cdn.steamcommunity.com/public/images/signinthroughsteam/sits_large_noborder.png"></a>
<?php
  } else {
?>
    <p>
      Welcome, <?=$user->Name; ?>!&nbsp; Choose a friend from your friend list
      to see the games you both have alongside games just your friend or just
      you have.&nbsp; Alternately, you can go to your game list to see how many
      of your friends have the games you have and how many of your friends have
      games you don’t.
    </p>

    <img class=avatar id=homeavatar src="<?=$user->GetAvatarUrl(64); ?>">
    <ul class=info>
      <li class=age>User information last checked <?=auText::HowLongAgo($user->data->userchk); ?> ago.&nbsp; <a href="/recheck.php?type=user">Check now</a></li>
<?php
    if($user->data->friendschk) {
?>
      <li class=age>Friend list last checked <?=auText::HowLongAgo($user->data->friendschk); ?> ago.&nbsp; <a href="/recheck.php?type=friends">Check now</a></li>
<?php
    } else {
?>
      <li class=age>Friend list has not yet been checked</li>
<?php
    }
    if($user->data->gameschk) {
?>
      <li class=age>Game list last checked <?=auText::HowLongAgo($user->data->gameschk); ?> ago.&nbsp; <a href="/recheck.php?type=games">Check now</a></li>
<?php
    } else {
?>
      <li class=age>Game list currently being checked</li>
<?php
    }
?>
    </ul>
<?php
    if(!$user->data->gameschk) {
?>
      <p>
        If this is your first time here, SteamPressure will start looking up
        your games soon.&nbsp; Maybe give it a few minutes before continuing to
        make sure it has everything.&nbsp; Your games will be automatically
        re-checked periodically.
      </p>
<?php
    }
?>
      <ul id=browse>
        <li><a href="friends/">Friends</a></li>
        <li><a href="games/">Games</a></li>
      </ul>
<?php
    $page->Heading('Join the SteamPressure group on Steam', 'joingroup');
?>
      <p>
        If you find a problem, have a suggestion, want to hear about changes to
        SteamPressure, or just want to show that you use this service, join the
        <a href="http://steamcommunity.com/groups/steampressure">SteamPressure group</a>
        on Steam.
      </p>
<?php
    $page->Heading('Install the SteamPressure for Steam user script', 'userscript');
?>
      <p>
        If your browser supports user scripts, you can add SteamPressure links
        to pages on Steam.&nbsp; This makes it easier to get to a friend or game
        on SteamPressure if you’re already at the corresponding page on Steam.&nbsp;
        Visit <a href="http://userscripts.org/scripts/show/126072">userscripts.org</a>
        and get some pressure hooked up to your Steam!
      </p>
<?php
  }
  $page->End();
?>
