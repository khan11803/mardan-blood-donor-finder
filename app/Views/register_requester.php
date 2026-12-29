<?php require __DIR__.'/layout.php';layout_head('Requester Account');?>
<div class="formwrap"><div class="pagehead"><span class="eyebrow dark">REQUESTER ACCOUNT</span><h1>Create requester account</h1><p>Post blood requests and track them from My Requests.</p></div>
<?php foreach($errors as $err):?><div class="error"><?=e($err)?></div><?php endforeach;?>
<form class="form" method="post"><label>Username<input name="username" required value="<?=e($old['username'])?>"></label>
<label>Password<input type="password" name="password" required minlength="8"></label>
<button class="btn wide" type="submit">Create Account</button></form></div><?php layout_foot();?>
