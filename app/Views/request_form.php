<?php require __DIR__.'/layout.php';layout_head('Request Blood');?>
<div class="formwrap"><div class="pagehead"><span class="eyebrow dark">URGENT HELP</span><h1>Post a blood request</h1><p>Matching eligible donors are notified inside the system and shown to you immediately.</p></div>
<?php foreach($errors as $err):?><div class="error"><?=e($err)?></div><?php endforeach;?>
<form class="form" method="post">
<label>Patient name<input name="patient_name" required placeholder="e.g. Muhammad Ilyas" value="<?=e($old['patient_name'])?>"></label>
<div class="formgrid"><label>Blood group needed<select name="blood_group" required><option value="">Select</option><?php foreach(BLOOD_GROUPS as $g):?><option <?=$old['blood_group']===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></label>
<label>Area<select name="area" required><option value="">Select</option><?php foreach(AREAS as $a):?><option <?=$old['area']===$a?'selected':''?>><?=e($a)?></option><?php endforeach;?></select></label></div>
<label>Hospital<input name="hospital" required value="<?=e($old['hospital'])?>"></label>
<div class="formgrid"><label>Contact phone<input name="contact_phone" required placeholder="03xx-xxxxxxx" value="<?=e($old['contact_phone'])?>"></label>
<label>Units needed<input type="number" name="units_needed" min="1" max="10" value="<?=e($old['units_needed'])?>"></label></div>
<div class="formgrid"><label>Urgency<select name="urgency"><?php foreach(['normal','urgent','critical'] as $u):?><option <?=$old['urgency']===$u?'selected':''?>><?=$u?></option><?php endforeach;?></select></label>
<label>Needed by<input type="date" name="needed_by" value="<?=e($old['needed_by'])?>"></label></div>
<label>Note<textarea name="note" rows="3"><?=e($old['note'])?></textarea></label>
<button class="btn wide" type="submit">Post Request & Notify Donors</button></form></div><?php layout_foot();?>
