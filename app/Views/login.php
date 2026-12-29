<?php require __DIR__.'/layout.php';layout_head('Login');?>
<div class="formwrap"><div class="pagehead"><span class="eyebrow dark">WELCOME BACK</span><h1>Login</h1><p>Admin, donor and requester — one login for all roles.</p></div>
<?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form class="form" method="post"><label>Username<input name="username" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn wide" type="submit">Login</button></form>

<p>New donor? <a href="index.php?page=register">Register as donor</a> · Need blood? <a href="index.php?page=register_requester">Create requester account</a></p></div>
<?php layout_foot();?>
