<?php require __DIR__.'/layout.php';layout_head('Open Requests');?>
<div class="pagehead"><span class="eyebrow dark">HELP NEEDED</span><h1>Open blood requests</h1><p>Critical requests first. Click a request to see matching donors.</p></div>
<?php if(!$requests):?><p class="empty">No open requests right now.</p><?php endif;?>
<?php foreach($requests as $r):?><article class="request urgency-<?=e($r['urgency'])?>"><span class="badge big"><?=e($r['blood_group'])?></span><div>
<strong><?=e($r['patient_name'])?></strong> needs <?=(int)$r['units_needed']?> unit(s)<br><?=e($r['hospital'])?>, <?=e($r['area'])?> · <?=strtoupper(e($r['urgency']))?>
<?php if($r['needed_by']):?> · Needed by <?=e($r['needed_by'])?><?php endif;?><br>
<?php if($r['note']):?><small><?=e($r['note'])?></small><br><?php endif;?>
<a class="btn small" href="tel:<?=e($r['contact_phone'])?>">Call <?=e($r['contact_phone'])?></a>
<a class="btn small secondary" href="index.php?page=request_detail&id=<?=(int)$r['id']?>">Matching donors</a></div></article><?php endforeach;?>
<?php layout_foot();?>
