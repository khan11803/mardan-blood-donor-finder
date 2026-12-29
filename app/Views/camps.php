<?php require __DIR__.'/layout.php';layout_head('Blood Camps');?>
<div class="pagehead"><span class="eyebrow dark">COMMUNITY</span><h1>Blood donation camps</h1>
<p><strong>Blood camps are events where people donate blood. Visit a camp near you to donate.</strong></p>
<p>Kisi bhi camp ke card par click karein, us camp ki poori detail khul jayegi. Har camp ki tareekh, jagah aur rabta number neeche diya hai. Camp par ja kar apna khoon dein, ye khoon hospitalon mein mareezon ke kaam ata hai. CNIC saath le kar jayen.</p></div>

<h2>Upcoming camps (<?=count($camps)?>)</h2>
<?php if($camps):?>
<div class="camp-grid">
<?php foreach($camps as $c): $days=(int)((strtotime($c['camp_date'])-strtotime(date('Y-m-d')))/86400); ?>
<article class="camp-card">
  <div class="datebox large"><strong><?=date('d',strtotime($c['camp_date']))?></strong><span><?=date('M Y',strtotime($c['camp_date']))?></span></div>
  <h3><a class="camp-title-link" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>"><?=e($c['title'])?></a></h3>
  <p><strong>Date:</strong> <?=date('l, d F Y',strtotime($c['camp_date']))?><?= $days===0?' (Today)':($days===1?' (Tomorrow)':' ('.$days.' days left)') ?></p>
  <p><strong>Venue:</strong> 📍 <?=e($c['location'])?></p>
  <p><strong>Area:</strong> <?=e($c['area'])?></p>
  <?php if(!empty($c['organizer'])):?><p><strong>Organizer:</strong> <?=e($c['organizer'])?></p><?php endif;?>
  <?php if(!empty($c['contact_phone'])):?><p><strong>Contact:</strong> <a href="tel:<?=e($c['contact_phone'])?>">📞 <?=e($c['contact_phone'])?></a></p><?php endif;?>
  <?php if(!empty($c['description'])):?><p class="muted"><?=e($c['description'])?></p><?php endif;?>
  <p><a class="btn small camp-detail-btn" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>">View full details &rarr;</a></p>
  <p class="muted"><small>Card par click karein, poori detail khul jayegi.</small></p>
</article>
<?php endforeach;?>
</div>
<?php else:?>
<p class="empty">No upcoming camps scheduled right now. Please check again soon, or become a donor so we can notify you when blood is needed.</p>
<?php endif;?>

<?php if(!empty($pastCamps)):?>
<h2>Past camps</h2>
<p class="muted">Ye camps ho chuke hain. Ane wale camps upar wale hisse mein dekhen.</p>
<div class="camp-grid">
<?php foreach($pastCamps as $c):?>
<article class="camp-card" style="opacity:.65">
  <div class="datebox large"><strong><?=date('d',strtotime($c['camp_date']))?></strong><span><?=date('M Y',strtotime($c['camp_date']))?></span></div>
  <h3><a class="camp-title-link" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>"><?=e($c['title'])?></a></h3>
  <p><strong>Date:</strong> <?=date('l, d F Y',strtotime($c['camp_date']))?> (finished)</p>
  <p><strong>Venue:</strong> 📍 <?=e($c['location'])?>, <?=e($c['area'])?></p>
  <?php if(!empty($c['organizer'])):?><p><strong>Organizer:</strong> <?=e($c['organizer'])?></p><?php endif;?>
  <p><a class="btn small secondary camp-detail-btn" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>">View details &rarr;</a></p>
</article>
<?php endforeach;?>
</div>
<?php endif;?>
<?php layout_foot();?>
