<?php require __DIR__.'/layout.php';layout_head('Home');?>
<section class="hero"><div class="hero-copy"><span class="eyebrow">MARDAN · EMERGENCY BLOOD NETWORK</span>
<h1>Need blood urgently<br>in Mardan?</h1><p>Search 60 registered donors by blood group and area in seconds. Only admin-Verified, available and eligible donors are shown — no more calling people one by one.</p>
<form class="searchbar" method="get"><input type="hidden" name="page" value="search">
<select name="blood_group" required><option value="">Blood group</option><?php foreach(BLOOD_GROUPS as $g):?><option><?=$g?></option><?php endforeach;?></select>
<select name="area"><option value="">All areas</option><?php foreach(AREAS as $a):?><option><?=e($a)?></option><?php endforeach;?></select>
<label class="check"><input type="checkbox" name="compatible" checked> Compatible groups</label>
<button class="btn" type="submit">Find Donors</button></form>
<div class="hero-actions"><a class="btn light" href="index.php?page=register">Become a Donor</a><a class="btn ghost" href="index.php?page=request">Post Blood Request</a></div></div>
<div class="hero-panel"><div class="bigdrop">🩸</div><strong><?=$stats['available']?></strong><span>donors available now</span><small>90-day eligibility rule applied automatically</small></div></section>

<section class="cards">
<div class="card"><strong><?=$stats['total']?></strong><span>Registered donors</span></div>
<div class="card teal"><strong><?=$stats['available']?></strong><span>Available now</span></div>
<div class="card orange"><strong><?=$open?></strong><span>Open requests</span></div>
<div class="card navy"><strong><?=$units?></strong><span>Units donated (history)</span></div>
</section>

<div class="section-head"><h2>Donors by blood group</h2><span>Click a group to search compatible donors</span></div>
<div class="chips"><?php foreach($byGroup as $r):?><a class="chip" href="index.php?page=search&blood_group=<?=urlencode($r['blood_group'])?>&compatible=1"><b><?=e($r['blood_group'])?></b> <?=(int)$r['c']?> donors</a><?php endforeach;?></div>

<div class="grid2"><section><div class="section-head"><h2>Latest urgent requests</h2><a href="index.php?page=requests">View all</a></div>
<?php if(!$requests):?><p class="empty">No open requests right now.</p><?php endif;?>
<?php foreach($requests as $r):?><article class="request urgency-<?=e($r['urgency'])?>"><span class="badge"><?=e($r['blood_group'])?></span><div><strong><?=e($r['patient_name'])?></strong> — <?=(int)$r['units_needed']?> unit(s), <?=e($r['hospital'])?>, <?=e($r['area'])?><br><small><?=strtoupper(e($r['urgency']))?> · Contact <?=e($r['contact_phone'])?></small><br><a href="index.php?page=request_detail&id=<?=(int)$r['id']?>">See matching donors →</a></div></article><?php endforeach;?></section>
<section><div class="section-head"><h2>Upcoming blood camps</h2><a href="index.php?page=camps">View all</a></div>
<?php foreach($camps as $c):?><article class="camp"><div class="datebox"><strong><?=date('d',strtotime($c['camp_date']))?></strong><span><?=date('M',strtotime($c['camp_date']))?></span></div><div><a href="index.php?page=camp_detail&id=<?=(int)$c['id']?>"><strong><?=e($c['title'])?></strong></a><br><small><?=e($c['location'])?>, <?=e($c['area'])?></small><p><?=e($c['description'])?></p></div></article><?php endforeach;?>
<div class="how"><h3>How it works</h3><ol><li>Search blood group + area.</li><li>System shows compatible, available, 90-day eligible donors.</li><li>Call donor directly or post a request — matching donors get notified.</li></ol></div></section></div>
<?php layout_foot();?>
