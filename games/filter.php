<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';
  if($user->Valid && isset($_POST['specs']) && $db->Change('update users set gamefilter=\'' . +$_POST['specs'] . '\' where id=\'' . addslashes($user->ID) . '\''))
    die('Updated games filter');
?>
