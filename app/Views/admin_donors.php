<?php require __DIR__.'/layout.php';layout_head('Manage Donors');?>
<div class="pagehead"><span class="eyebrow dark">ADMIN</span><h1>Manage donors (<?=count($donors)?>)</h1></div>
<form class="searchbar cardbar" method="get"><input type="hidden" name="page" value="admin"><input type="hidden" name="action" value="donors">
<input name="q" placeholder="Search name, phone or area" value="<?=e($_GET['q']??'')?>">
<select name="group"><option value="">All groups</option><?php foreach(BLOOD_GROUPS as $g):?><option <?=(($_GET['group']??'')===$g)?'selected':''?>><?=$g?></option><?php endforeach;?></select>
<button class="btn" type="submit">Search</button><a class="btn secondary" href="index.php?page=admin&action=donors">Reset</a></form>
<div class="tablewrap"><table><tr><th>Name</th><th>Group</th><th>Area</th><th>Phone</th><th>Age</th><th>Last donated</th><th>Available</th><th>Verification</th><th>Document / Selfie (admin only)</th><th>Actions</th></tr>
<?php foreach($donors as $d):?><tr><td><strong><?=e($d['name'])?></strong></td><td><span class="badge"><?=e($d['blood_group'])?></span></td>
<td><?=e($d['area'])?></td><td><?=e($d['phone'])?></td><td><?=(int)$d['age']?></td>
<td><?=$d['last_donation_date']?e($d['last_donation_date']):'Never'?></td><td><?=$d['is_available']?'Yes':'No'?></td><td><span class="vstatus <?=e($d['verification_status'])?>"><?=e(ucfirst($d['verification_status']))?></span><?php if($d['cnic_last4']):?><br><small>CNIC …<?=e($d['cnic_last4'])?></small><?php endif;?></td>
<td><?php if($d['document_path']):?><a target="_blank" title="CNIC / student card — click to enlarge" href="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=doc"><img src="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=doc" alt="CNIC / student card" style="width:90px;border:1px solid #ccc;border-radius:6px"></a><?php endif;?>
<?php if($d['selfie_path']):?><a target="_blank" title="Selfie — click to enlarge" href="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=selfie"><img src="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=selfie" alt="Selfie" style="width:60px;border:1px solid #ccc;border-radius:6px"></a><?php endif;?>
<?php if(!$d['document_path']&&!$d['selfie_path']):?><small class="muted">—</small><?php endif;?></td>
<td class="actions"><a class="btn small secondary" href="index.php?page=admin&action=edit_donor&id=<?=(int)$d['id']?>">Edit</a>
<form method="post" action="index.php?page=admin&action=delete_donor" onsubmit="return confirm('Delete this donor?')"><input type="hidden" name="id" value="<?=(int)$d['id']?>"><button class="btn small danger" type="submit">Delete</button></form></td></tr><?php endforeach;?>
</table></div><?php layout_foot();?>
