<?php
  require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/lib/steampressure.php';

  if($user->ID != '76561197983169189')
    $page->Show404();

  if(isset($_GET['step'])) {
    $output = array();
    setlocale(LC_CTYPE, 'en_US.UTF-8');
    header('Content-Type: application/json; charset=utf-8');
    switch($_GET['step']) {
      case 'update':
        $cmd = '/usr/bin/svn update --non-interactive ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']);
        $status = exec($cmd, $output);
        break;
      case 'merge':
        $status = exec('/usr/bin/svn merge --non-interactive http://svn.track7.org/steampressure/dev/ ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']), $output);
        break;
      case 'commit':
        $status = exec('/usr/bin/svn commit --non-interactive -m \'\'' . escapeshellarg($_POST['message']) . ' --username ' . escapeshellarg($_POST['username']) . ' --password ' . escapeshellarg($_POST['password']) . ' ' . escapeshellarg($_SERVER['DOCUMENT_ROOT']));
        break;
      default:
        $status = 'Error';
        $output = 'Unknown step ' . $_GET['step'];
        break;
    }
    die(json_encode(array('step' => $_GET['step'], 'status' => $status, 'output' => $output)));
  }

  $page->Start('Update', 'Update SteamPressure to Latest SVN Dev Branch');

  $svnf = new auForm('svn', null, 'post', true);
  $svnf->Add(new auFormString('username', 'SVN Username', 'Username for SVN commit', true));
  $svnf->Add(new auFormPassword('password', 'SVN Password', 'Password for SVN commit', true));
  $svnf->Add(new auFormMultiString('message', 'Message', 'Message to describe this commit', false, 'merge dev branch'));
  $svnf->Add(new auFormButtons('Update SteamPressure', 'Merge the latest dev branch to the site and commit to the live branch'));

  if($svnf->CheckInput(true))
    $page->Error('This feature requires Javascript');
  $svnf->WriteHTML(true);
  $page->End();
?>
