<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  if($user->ID != '76561197983169189')
    $page->Show404();

  $page->Start('Update', 'Update SteamPressure to Latest SVN Dev Branch');

  $svnf = new auForm('svn', null, 'post', true);
  $svnf->Add(new auFormString('username', 'SVN Username', 'Username for SVN commit', true));
  $svnf->Add(new auFormPassword('password', 'SVN Password', 'Password for SVN commit', true));
  $svnf->Add(new auFormMultiString('message', 'Message', 'Message to describe this commit', false, 'merge dev branch'));
  $svnf->Add(new auFormButtons('Update SteamPressure', 'Merge the latest dev branch to the site and commit to the live branch'));

  if($svnf->CheckInput(true)) {
    $output = array();
    setlocale(LC_CTYPE, 'en_US.UTF-8');
    exec('/usr/bin/svn update ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']), $output);
    exec('/usr/bin/svn merge --reintegrate http://svn.track7.org/steampressure/dev/ ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']), $output);
    exec('/usr/bin/svn commit -m \'\'' . escapeshellarg($_POST['message']) . ' --username ' . escapeshellarg($_POST['username']) . ' --password ' . escapeshellarg($_POST['password']) . ' ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']));
?>
      <pre><?=htmlspecialchars(implode("\n", $output)); ?></pre>
<?php
  }
  $svnf->WriteHTML(true);
  $page->End();
?>
