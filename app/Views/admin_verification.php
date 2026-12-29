<?php require __DIR__.'/layout.php';layout_head('Verify Donors');?>
<div class="pagehead"><span class="eyebrow dark">ADMIN · ANTI-FAKE</span><h1>Donor verification</h1>
<p>Pending donors public search mein <strong>nahi</strong> dikhte. Neeche donor ka <strong>CNIC / student card</strong> aur <strong>selfie</strong> dono tasveerein dikhti hain — tasveer par click karein to bari ho jayegi. Ye tasveerein sirf admin ko dikhti hain, public ko kabhi nahi. Check kar ke Approve karein, fake ho to Reject. Approve/Reject par donor ko notification jayegi. <strong>Phone:</strong> system ne format aur network prefix (030x–034x, 0355) check kiya hai, lekin number asal mein donor ka hai ya nahi ye SMS OTP ke baghair website nahi jaan sakti (us ke liye paid SMS gateway chahiye) — shak ho to admin call kar ke confirm kare.</p></div>
<section class="cards">
<div class="card orange"><strong><?=$vcounts['pending']?></strong><span>Pending</span></div>
<div class="card teal"><strong><?=$vcounts['verified']?></strong><span>Verified</span></div>
<div class="card"><strong><?=$vcounts['rejected']?></strong><span>Rejected</span></div></section>
<?php if(!$pending):?><p class="empty">No pending donors. Sab verify ho chuke hain.</p><?php endif;?>
<div class="tablewrap"><table class="verify-table"><tr><th>Name</th><th>Group</th><th>Area</th><th>Phone</th><th>Email</th><th>CNIC last 4</th><th>ID note</th><th>Age</th><th>Auto score</th><th>Document / Selfie</th><th>Admin note + Action</th></tr>
<?php foreach($pending as $d):?><tr><td><strong><?=e($d['name'])?></strong></td><td><span class="badge"><?=e($d['blood_group'])?></span></td>
<td><?=e($d['area'])?></td><td><?=e($d['phone'])?><br><small class="muted">format ✓ · ownership unverified</small></td><td><?=e($d['email']??'—')?></td>
<td><?= $d['cnic_last4']?'…'.e($d['cnic_last4']):'—'?></td><td><?=e($d['id_note']??'—')?><?php if($d['admin_note']):?><br><small><?=e($d['admin_note'])?></small><?php endif;?></td><td><?=(int)$d['age']?></td><td><strong><?=(int)$d['auto_score']?>/100</strong><br><small><?=e($d['verification_reason']??'')?></small><br><small>Face: <?=is_null($d['face_detected'])?'unknown':($d['face_detected']?'✓ detected':'✗ none')?></small></td>
<td style="min-width:170px"><?php if($d['document_path']):?><a target="_blank" title="Click to enlarge" href="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=doc"><img src="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=doc" alt="CNIC / student card" style="width:150px;max-width:100%;border:1px solid #ccc;border-radius:8px;display:block"></a><small><strong>CNIC / Student card</strong> — click to enlarge</small><?php else:?><small class="muted">No CNIC/student card uploaded (demo donor)</small><?php endif;?><br>
<?php if($d['selfie_path']):?><a target="_blank" title="Click to enlarge" href="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=selfie"><img src="index.php?page=admin_doc&id=<?=(int)$d['id']?>&type=selfie" alt="Donor selfie" style="width:120px;max-width:100%;border:1px solid #ccc;border-radius:8px;display:block;margin-top:6px"></a><small><strong>Selfie</strong> — click to enlarge</small><?php else:?><small class="muted">No selfie uploaded (demo donor)</small><?php endif;?></td>
<td><form method="post" action="index.php?page=admin&action=verify_donor" class="actions">
<input type="hidden" name="id" value="<?=(int)$d['id']?>">
<input name="admin_note" placeholder="Admin note (optional)">
<button class="btn small" type="submit" name="status" value="verified">✓ Approve</button>
<button class="btn small danger" type="submit" name="status" value="rejected">Reject</button></form></td></tr><?php endforeach;?>
</table></div><?php layout_foot();?>
