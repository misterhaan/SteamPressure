<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  $page->Start('404 Not Found', 'Are you lost?');
?>
      <p>
        Oops, somebody sent you to a dead end — there’s nothing here!&nbsp; If
        it was us, we’re sorry, but if you were just typing in whatever up
        there you should probably expect this sort of thing.
      </p>
<?php
  $page->End();
?>
