<?php function layout_head(string $title): void { $u=$_SESSION['user']??null; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | Mardan Blood Donor Finder</title><link rel="stylesheet" href="assets/css/style.css?v=20261224f"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="drop">🩸</span><span>Mardan Blood<small>Donor Finder</small></span></a>
<nav>
<a href="index.php">Home</a><a href="index.php?page=search">Find Donor</a><a href="index.php?page=requests">Open Requests</a><a href="index.php?page=camps">Blood Camps</a>
<?php if($u): ?>
  <?php if($u['role']==='admin'): ?><a href="index.php?page=admin">Admin Dashboard</a><?php endif; ?>
  <?php if($u['role']==='donor'): ?><a href="index.php?page=profile">My Profile</a><?php endif; ?>
  <?php if($u['role']==='requester'): ?><a href="index.php?page=my_requests">My Requests</a><?php endif; ?>
  <span class="userpill">Hi, <?=e($u['username'])?> (<?=e($u['role'])?>)</span><a href="index.php?page=logout">Logout</a>
<?php else: ?>
  <a href="index.php?page=register">Become Donor</a><a href="index.php?page=request">Request Blood</a><a class="navbtn" href="index.php?page=login">Login</a>
<?php endif; ?>
</nav></header><main class="container">
<?php if(!empty($_SESSION['flash'])):?><div class="flash"><?=e($_SESSION['flash'])?></div><?php unset($_SESSION['flash']);endif; ?>
<?php } function layout_foot(): void { ?>
</main><footer><strong>Save a life — donate blood.</strong> A donor can donate again after 90 days.<br>Mardan Blood Donor Finder · Web Development Project · UET Mardan<br>Version v4.4 (live validation) · Group Members: Usman Akbar · Aamir Muhammad · Muhammad Jamal</footer>
<script src="assets/js/app.js?v=20261224f"></script></body></html><?php } ?>
