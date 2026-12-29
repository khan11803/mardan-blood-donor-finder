<?php require __DIR__.'/layout.php';layout_head('Manage Requests');?>
<div class="pagehead"><span class="eyebrow dark">ADMIN</span><h1>Manage blood requests (<?=count($requests)?>)</h1></div>
<div class="tablewrap"><table><tr><th>Patient</th><th>Group</th><th>Hospital / Area</th><th>Contact</th><th>Urgency</th><th>Status</th><th>Actions</th></tr>
<?php foreach($requests as $r):?><tr><td><strong><?=e($r['patient_name'])?></strong></td><td><span class="badge"><?=e($r['blood_group'])?></span></td>
<td><?=e($r['hospital'])?>, <?=e($r['area'])?></td><td><?=e($r['contact_phone'])?></td><td><?=e($r['urgency'])?></td><td><b><?=e($r['status'])?></b></td>
<td class="actions"><a class="btn small secondary" href="index.php?page=request_detail&id=<?=(int)$r['id']?>">Matches</a>
<form method="post" action="index.php?page=admin&action=request_status"><input type="hidden" name="id" value="<?=(int)$r['id']?>">
<select name="status"><?php foreach(['open','fulfilled','closed'] as $s):?><option <?=$r['status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select>
<button class="btn small" type="submit">Save</button></form>
<form method="post" action="index.php?page=admin&action=delete_request" onsubmit="return confirm('Delete this request?')"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn small danger" type="submit">Delete</button></form></td></tr><?php endforeach;?>
</table></div><?php layout_foot();?>
