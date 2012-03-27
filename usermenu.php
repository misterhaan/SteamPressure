<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  if(!$user->Valid) {
  } else {
    $page->Start('User Options');
?>
      <ul>
        <li><a href="/games/">Games</a></li>
        <li><a href="/friends/">Friends</a></li>
        <li><a href="/party/">Party</a></li>
        <li><a href="/?logout">Sign out</a></li>
      </ul>
<?
  }
  $page->End();
?>
