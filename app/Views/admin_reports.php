<?php require __DIR__.'/layout.php';layout_head('Fake Donor Reports');?>
<div class="pagehead"><span class="eyebrow dark">ADMIN · ANTI-FAKE</span><h1>Fake donor reports (<?=count($reports)?>)</h1>
<p>3 open reports par donor khud Pending ho kar public search se chhup jata hai, jab tak admin review na kare.</p></div>
<?php if(!$reports):?><p class="empty">No reports yet.</p><?php endif;?>
<div class="tablewrap"><table><tr><th>Donor</th><th>Phone</th><th>Status</th><th>Reporter</th><th>Reason</th><th>Report status</th><th>Date</th><th>Action</th></tr>
<?php foreach($reports as $r):?><tr><td><strong><?=e($r['donor_name'])?></strong></td><td><?=e($r['phone'])?></td>
<td><span class="vstatus <?=e($r['verification_status'])?>"><?=e(ucfirst($r['verification_status']))?></span></td>
<td><?=e($r['reporter_name'])?></td><td><?=e($r['reason'])?></td><td><?=e($r['status'])?></td><td><?=e($r['created_at'])?></td>
<td><?php if($r['status']==='open'):?><form method="post" action="index.php?page=admin&action=review_report"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn small secondary" type="submit">Mark Reviewed</button></form><?php endif;?>
<a class="btn small" href="index.php?page=admin&action=verification">Verification</a></td></tr><?php endforeach;?>
</table></div><?php layout_foot();?>
