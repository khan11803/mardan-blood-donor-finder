<?php require __DIR__.'/layout.php';layout_head('Find Donor');?>
<div class="pagehead"><span class="eyebrow dark">DONOR SEARCH</span><h1>Find a blood donor</h1><p>Only <strong>Verified</strong>, available donors who last donated 90+ days ago (or never) are shown. Pending/fake donors are hidden.</p></div>
<form class="searchbar cardbar" method="get"><input type="hidden" name="page" value="search">
<select name="blood_group" required><option value="">Blood group</option><?php foreach(BLOOD_GROUPS as $g):?><option <?=$group===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select>
<select name="area"><option value="">All areas</option><?php foreach(AREAS as $a):?><option <?=$area===$a?'selected':''?>><?=e($a)?></option><?php endforeach;?></select>
<select name="sort"><option value="exact" <?=$sort==='exact'?'selected':''?>>Exact group first</option><option value="rested" <?=$sort==='rested'?'selected':''?>>Longest rested</option><option value="age" <?=$sort==='age'?'selected':''?>>Youngest first</option><option value="name" <?=$sort==='name'?'selected':''?>>Name A-Z</option></select>
<label class="check"><input type="checkbox" name="compatible" <?=$compatible?'checked':''?>> Include compatible groups</label>
<button class="btn" type="submit">Search</button></form>
<?php if($results!==null):?>
<div class="section-head"><h2><?=$total?> available donor(s) for <?=e($group)?><?=$area?' in '.e($area):''?></h2><span>Page <?=$page?> of <?=$pages?></span></div>
<?php if(!$results):?><p class="empty">No available donor found. Try compatible groups, all areas, or <a href="index.php?page=request">post a blood request</a>.</p>
<?php else:?><div class="donor-grid"><?php foreach($results as $d):?>
<article class="donor-card"><div class="avatar"><?=e(strtoupper(substr($d['name'],0,1)))?></div><span class="badge big"><?=e($d['blood_group'])?></span>
<h3><?=e($d['name'])?> <span class="verified-badge" title="Admin verified">✓ Verified</span></h3><p>📍 <?=e($d['area'])?> · Age <?=(int)$d['age']?> · <?=e($d['gender'])?></p>
<p class="muted">Last donated: <?=$d['last_donation_date']?e($d['last_donation_date']):'Never'?></p>
<span class="avail">● Available & eligible</span><a class="btn call" href="tel:<?=e($d['phone'])?>">Call <?=e($d['phone'])?></a>
<details class="reportbox"><summary>⚠ Report fake donor</summary><form method="post" action="index.php?page=report_donor">
<input type="hidden" name="donor_id" value="<?=(int)$d['id']?>">
<input name="reporter_name" placeholder="Your name (optional)">
<input name="reason" required placeholder="Reason: fake number / not responding">
<button class="btn small danger" type="submit">Send Report to Admin</button></form></details></article>
<?php endforeach;?></div>
<nav class="pagination"><?php for($i=1;$i<=$pages;$i++):?><a class="<?=$i===$page?'active':''?>" href="index.php?page=search&blood_group=<?=urlencode($group)?>&area=<?=urlencode($area)?>&sort=<?=$sort?><?=$compatible?'&compatible=1':''?>&p=<?=$i?>"><?=$i?></a><?php endfor;?></nav>
<?php endif;endif;layout_foot();?>
