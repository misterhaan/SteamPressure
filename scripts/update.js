addStartupFunction(enableSvn);

function enableSvn() {
  var frm = document.getElementById("frmsvn");
  if(frm)
    frm.onsubmit = svnUpdate;
}

function svnUpdate() {
  var h2 = document.createElement("h2");
  h2.appendChild(document.createTextNode("SVN Update"));
  this.parentNode.insertBefore(h2, this);
  var pre = document.createElement("pre");
  pre.appendChild(document.createTextNode("working..."));
  this.parentNode.insertBefore(pre, this);
  getAsync(location.href + "?step=update", svnUpdateFinished, pre);
  return false;
}

function svnUpdateFinished(req, pre) {
  var result = eval("(" + req.responseText + ")");
  pre.firstChild.nodeValue += "done with " + result.status + "\n\n"
      + result.output.join("\n");
  svnMerge(pre);
}

function svnMerge(pre) {
  var h2 = document.createElement("h2");
  h2.appendChild(document.createTextNode("SVN Merge"));
  pre.parentNode.insertBefore(h2, pre.nextSibling);
  var merge = document.createElement("pre");
  merge.appendChild(document.createTextNode("working..."));
  h2.parentNode.insertBefore(merge, h2.nextSibling);
  getAsync(location.href + "?step=merge", svnMergeFinished, merge);
}

function svnMergeFinished(req, pre) {
  var result = eval("(" + req.responseText + ")");
  pre.firstChild.nodeValue += "done with " + result.status + "\n\n"
      + result.output.join("\n");
  svnCommit(pre);
}

function svnCommit(pre) {
  var h2 = document.createElement("h2");
  h2.appendChild(document.createTextNode("SVN Commit"));
  pre.parentNode.insertBefore(h2, pre.nextSibling);
  var commit = document.createElement("pre");
  commit.appendChild(document.createTextNode("working..."));
  h2.parentNode.insertBefore(commit, h2.nextSibling);
  var params = new Array();
  var p = 0;
  var fld = document.getElementById("fldusername");
  if(fld)
    params[p++] = fld.name + "=" + encodeURIComponent(fld.value);
  fld = document.getElementById("fldpassword");
  if(fld)
    params[p++] = fld.name + "=" + encodeURIComponent(fld.value);
  fld = document.getElementById("fldmessage");
  if(fld)
    params[p++] = fld.name + "=" + encodeURIComponent(fld.value);
  postAsync(location.href + "?step=commit", svnCommitFinished, commit, params);
}

function svnCommitFinished(req, pre) {
  var result = eval("(" + req.responseText + ")");
  pre.firstChild.nodeValue += "done with " + result.status + "\n\n"
      + result.output.join("\n");
}
