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
  getAsync(location.href + "?step=update", svnUpdateFinished, this);
  return false;
}

function svnUpdateFinished(req, form) {
  var result = eval("(" + req.responseText + ")");
  var pre = document.createElement("pre");
  pre.appendChild(document.createTextNode(result.output.join("\n")));
  form.parentNode.insertBefore(pre, form);
  svnMerge(form);
}

function svnMerge(form) {
  var h2 = document.createElement("h2");
  h2.appendChild(document.createTextNode("SVN Merge"));
  form.parentNode.insertBefore(h2, form);
  getAsync(location.href + "?step=merge", svnMergeFinished, form);
}

function svnMergeFinished(req, form) {
  var result = eval("(" + req.responseText + ")");
  var merge = document.createElement("pre");
  merge.appendChild(document.createTextNode(result.output.join("\n")));
  form.parentNode.insertBefore(merge, form);
  svnCommit(form);
}

function svnCommit(form) {
  var h2 = document.createElement("h2");
  h2.appendChild(document.createTextNode("SVN Commit"));
  form.parentNode.insertBefore(h2, form);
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
  postAsync(location.href + "?step=commit", svnCommitFinished, form, params);
}

function svnCommitFinished(req, form) {
  var result = eval("(" + req.responseText + ")");
  var commit = document.createElement("pre");
  commit.appendChild(document.createTextNode(result.output.join("\n")));
  form.parentNode.insertBefore(commit, form);
}
