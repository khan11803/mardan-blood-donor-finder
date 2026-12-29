<?php require __DIR__.'/layout.php';layout_head('My Requests');?>
<div class="pagehead"><span class="eyebrow dark">REQUEST TRACKING</span><h1>My blood requests</h1><p>Track status and open matching donors for each request.</p></div>
<p><a class="btn" href="index.php?page=request">+ Post New Request</a></p>
<?php if(!$requests):?><p class="empty">You have not posted any request yet.</p><?php endif;?>
<?php foreach($requests as $r):?><article class="request urgency-<?=e($r['urgency'])?>"><span class="badge big"><?=e($r['blood_group'])?></span><div>
<strong><?=e($r['patient_name'])?></strong> — <?=(int)$r['units_needed']?> unit(s), <?=e($r['hospital'])?>, <?=e($r['area'])?><br>
<small>Status: <b><?=e($r['status'])?></b> · Urgency <?=e($r['urgency'])?> · Posted <?=e($r['created_at'])?></small><br>
<a class="btn small secondary" href="index.php?page=request_detail&id=<?=(int)$r['id']?>">Matching donors</a></div></article><?php endforeach;?>
<?php layout_foot();?>
