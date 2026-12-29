<?php require __DIR__.'/layout.php';layout_head('Request Detail');?>
<div class="pagehead"><span class="eyebrow dark">REQUEST DETAIL</span><h1><?=e($request['patient_name'])?> needs <?=e($request['blood_group'])?></h1>
<p><?=(int)$request['units_needed']?> unit(s) · <?=e($request['hospital'])?>, <?=e($request['area'])?> · <?=strtoupper(e($request['urgency']))?> · Status <?=e($request['status'])?></p>
<a class="btn" href="tel:<?=e($request['contact_phone'])?>">Call <?=e($request['contact_phone'])?></a></div>
<div class="section-head"><h2>Matching donors in <?=e($request['area'])?> (<?=count($areaMatches)?>)</h2></div>
<?php if(!$areaMatches):?><p class="empty">No eligible matching donor in this area right now. See all areas below.</p><?php endif;?>
<div class="donor-grid"><?php foreach($areaMatches as $d):?><article class="donor-card"><span class="badge big"><?=e($d['blood_group'])?></span><h3><?=e($d['name'])?></h3><p>📍 <?=e($d['area'])?> · Age <?=(int)$d['age']?></p><span class="avail">● Available & eligible</span><a class="btn call" href="tel:<?=e($d['phone'])?>">Call <?=e($d['phone'])?></a></article><?php endforeach;?></div>
<div class="section-head"><h2>Matching donors — all areas (<?=count($matches)?>)</h2><span>Compatible groups included</span></div>
<div class="donor-grid"><?php foreach($matches as $d):?><article class="donor-card"><span class="badge big"><?=e($d['blood_group'])?></span><h3><?=e($d['name'])?></h3><p>📍 <?=e($d['area'])?> · Age <?=(int)$d['age']?></p><span class="avail">● Available & eligible</span><a class="btn call" href="tel:<?=e($d['phone'])?>">Call <?=e($d['phone'])?></a></article><?php endforeach;?></div>
<?php layout_foot();?>
