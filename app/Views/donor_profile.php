<?php require __DIR__.'/layout.php';layout_head('My Donor Profile');$eligible=Donor::isEligible($donor);?>
<div class="profile-hero"><div class="avatar large"><?=e(strtoupper(substr($donor['name'],0,1)))?></div><div>
<span class="eyebrow">DONOR PROFILE</span><h1><?=e($donor['name'])?> <span class="badge big"><?=e($donor['blood_group'])?></span></h1>
<p>📍 <?=e($donor['area'])?> · <?=e($donor['phone'])?> · Age <?=(int)$donor['age']?></p>
<?php if(($donor['verification_status']??'')==='verified'):?><span class="verified-badge">✓ Verified donor</span><?php elseif(($donor['verification_status']??'')==='pending'):?><span class="pending-badge">⏳ Pending verification — admin approval ke baad public search mein dikhenge</span><?php else:?><span class="pending-badge">Rejected by admin</span><?php endif;?><br>
<span class="<?=$eligible?'avail':'unavail'?>"><?=$eligible?'● Available & eligible to donate':'● Not eligible / unavailable right now'?></span></div>
<form method="post"><input type="hidden" name="action" value="toggle"><button class="btn light" type="submit"><?=$donor['is_available']?'Mark Unavailable':'Mark Available'?></button></form></div>
<?php foreach($errors as $err):?><div class="error"><?=e($err)?></div><?php endforeach;?>
<p class="muted">Auto verification score: <strong><?=(int)$donor['auto_score']?>/100</strong> — <?=e($donor['verification_reason']??'')?></p><div class="grid2"><section class="panel"><h2>Update profile</h2>
<form class="form" method="post"><input type="hidden" name="action" value="update">
<label>Full name<input name="name" required value="<?=e($donor['name'])?>"></label>
<div class="formgrid"><label>Blood group<select name="blood_group"><?php foreach(BLOOD_GROUPS as $g):?><option <?=$donor['blood_group']===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></label>
<label>Area<select name="area"><?php foreach(AREAS as $a):?><option <?=$donor['area']===$a?'selected':''?>><?=e($a)?></option><?php endforeach;?></select></label></div>
<div class="formgrid"><label>Phone<input name="phone" required value="<?=e($donor['phone'])?>"></label>
<label>Age<input type="number" name="age" min="18" max="60" value="<?=e($donor['age'])?>"></label></div>
<div class="formgrid"><label>Gender<select name="gender"><option <?=$donor['gender']==='Male'?'selected':''?>>Male</option><option <?=$donor['gender']==='Female'?'selected':''?>>Female</option></select></label>
<label>Last donation<input type="date" name="last_donation_date" max="<?=date('Y-m-d')?>" value="<?=e($donor['last_donation_date']??'')?>"></label></div>
<label class="check"><input type="checkbox" name="is_available" <?=$donor['is_available']?'checked':''?>> I am available for donation</label>
<button class="btn wide" type="submit">Save Profile</button></form>
<h2>Add donation history</h2>
<form class="form" method="post"><input type="hidden" name="action" value="history">
<div class="formgrid"><label>Date<input type="date" name="donation_date" required max="<?=date('Y-m-d')?>"></label>
<label>Units<input type="number" name="units" min="1" max="3" value="1"></label></div>
<label>Hospital<input name="hospital" required placeholder="Mardan Medical Complex"></label>
<button class="btn secondary wide" type="submit">Add Donation</button></form></section>
<section>
<div class="panel"><h2>Notifications <?php if($unread):?><span class="badge"><?=$unread?> new</span><?php endif;?></h2>
<?php if(!$notifications):?><p class="muted">No notifications yet. When a matching request is posted, it will appear here.</p><?php endif;?>
<?php foreach($notifications as $n):?><article class="notif <?=$n['is_read']?'':'unread'?>"><strong><?=e($n['title'])?></strong><p><?=e($n['message'])?></p><small><?=e($n['created_at'])?></small>
<?php if($n['request_id']):?> <a href="index.php?page=request_detail&id=<?=(int)$n['request_id']?>">Open request</a><?php endif;?>
<?php if(!$n['is_read']):?><form method="post" class="inline"><input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?=(int)$n['id']?>"><button class="btn small secondary" type="submit">Mark read</button></form><?php endif;?></article><?php endforeach;?></div>
<div class="panel"><h2>Matching open requests</h2>
<?php if(!$matching):?><p class="muted">No open request matches your blood group right now.</p><?php endif;?>
<?php foreach(array_slice($matching,0,8) as $r):?><article class="request urgency-<?=e($r['urgency'])?>"><span class="badge"><?=e($r['blood_group'])?></span><div><strong><?=e($r['patient_name'])?></strong> — <?=e($r['hospital'])?>, <?=e($r['area'])?><br><a href="tel:<?=e($r['contact_phone'])?>">Call <?=e($r['contact_phone'])?></a> · <a href="index.php?page=request_detail&id=<?=(int)$r['id']?>">Detail</a></div></article><?php endforeach;?></div>
<div class="panel"><h2>My donation history</h2>
<?php if(!$history):?><p class="muted">No donation history yet.</p><?php endif;?>
<?php foreach($history as $h):?><p>🩸 <strong><?=e($h['donation_date'])?></strong> — <?=(int)$h['units']?> unit(s), <?=e($h['hospital'])?></p><?php endforeach;?></div>
</section></div>
<?php layout_foot();?>
