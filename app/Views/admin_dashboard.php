<?php require __DIR__.'/layout.php';layout_head('Admin Dashboard');
function bars($rows,$label,$max){foreach($rows as $r){$v=(int)$r['c'];$w=$max?round($v/$max*100):0;echo '<div class="bar-row"><span>'.e($r[$label]).'</span><div class="bar"><i style="width:'.$w.'%"></i></div><b>'.$v.'</b></div>';}}
$maxG=max(array_column($byGroup,'c')?:[1]);$maxA=max(array_column($byArea,'c')?:[1]);$maxS=max(array_column($byStatus,'c')?:[1]);?>
<div class="pagehead"><span class="eyebrow dark">ADMIN</span><h1>Admin dashboard</h1><p>Whole blood network at a glance.</p></div>
<section class="cards">
<div class="card"><strong><?=$stats['total']?></strong><span>Total donors</span></div>
<div class="card teal"><strong><?=$stats['available']?></strong><span>Available & eligible</span></div>
<div class="card orange"><strong><?=$open?></strong><span>Open requests</span></div>
<div class="card navy"><strong><?=$units?></strong><span>Units in history</span></div>
<div class="card"><strong><?=$camps?></strong><span>Upcoming camps</span></div>
<div class="card orange"><strong><?=$vcounts['pending']?></strong><span>Pending verification</span></div>
<div class="card teal"><strong><?=$vcounts['verified']?></strong><span>Verified donors</span></div>
<div class="card"><strong><?=$openReports?></strong><span>Open fake reports</span></div>
</section>
<p class="admin-actions"><a class="btn" href="index.php?page=admin&action=donors">Manage Donors</a>
<a class="btn secondary" href="index.php?page=admin&action=requests">Manage Requests</a>
<a class="btn secondary" href="index.php?page=admin&action=camps">Manage Camps</a>
<a class="btn" href="index.php?page=admin&action=verification">Verify Donors (<?=$vcounts['pending']?> pending)</a>
<a class="btn secondary" href="index.php?page=admin&action=reports">Fake Reports (<?=$openReports?>)</a></p>
<div class="grid3">
<section class="panel"><h2>Donors by blood group</h2><?php bars($byGroup,'blood_group',$maxG);?></section>
<section class="panel"><h2>Donors by area</h2><?php bars($byArea,'area',$maxA);?></section>
<section class="panel"><h2>Requests by status</h2><?php bars($byStatus,'status',$maxS);?>
<h2>Users by role</h2><?php foreach($roles as $r):?><p><strong><?=e($r['role'])?>:</strong> <?=(int)$r['c']?></p><?php endforeach;?></section>
</div>
<?php layout_foot();?>
