<?php
  $bkg = true;
  require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/lib/steampressure.php';
  $tomorrow = strtotime(date('Y-m-d') . ' 00:00:00');
  $today = strtotime(date('Y-m-d', $tomorrow - 43200) . ' 00:00:00');
  echo 'collecting stats from ' . date('Y-m-d H:i:s', $today) . ' to ' . date('Y-m-d H:i:s', $tomorrow) . "\n";
  $count = 'select count(1) from users where lastpage>' . $today;
  $count = $db->GetValue($count);
  echo $count . ' users today';
  $total = 'select count(1) from users where lastpage is not null';
  $total = $db->GetValue($total);
  echo '; ' . $total . " users total\n";
  $db->Put('insert into stats (date, users, totalusers) values (\'' . date('Y-m-d', $today) . '\', ' . $count . ', ' . $total . ')');
?>
