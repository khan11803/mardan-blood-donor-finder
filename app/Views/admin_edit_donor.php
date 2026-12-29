<?php require __DIR__.'/layout.php';layout_head('Edit Donor');$old=$donor;?>
<div class="formwrap"><h1>Edit donor</h1>
<?php foreach($errors??[] as $err):?><div class="error"><?=e($err)?></div><?php endforeach;?>
<form class="form" method="post" action="index.php?page=admin&action=edit_donor">
<input type="hidden" name="id" value="<?=(int)$old['id']?>">
<label>Full name<input name="name" required value="<?=e($old['name'])?>"></label>
<div class="formgrid"><label>Blood group<select name="blood_group"><?php foreach(BLOOD_GROUPS as $g):?><option <?=$old['blood_group']===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></label>
<label>Area<select name="area"><?php foreach(AREAS as $a):?><option <?=$old['area']===$a?'selected':''?>><?=e($a)?></option><?php endforeach;?></select></label></div>
<div class="formgrid"><label>Phone<input name="phone" required value="<?=e($old['phone'])?>"></label>
<label>Age<input type="number" name="age" min="18" max="60" required value="<?=e($old['age'])?>"></label></div>
<div class="formgrid"><label>Gender<select name="gender"><option <?=$old['gender']==='Male'?'selected':''?>>Male</option><option <?=$old['gender']==='Female'?'selected':''?>>Female</option></select></label>
<label>Last donation<input type="date" name="last_donation_date" value="<?=e($old['last_donation_date']??'')?>"></label></div>
<label class="check"><input type="checkbox" name="is_available" <?=!empty($old['is_available'])?'checked':''?>> Available</label>
<button class="btn wide" type="submit">Save Changes</button></form></div><?php layout_foot();?>
