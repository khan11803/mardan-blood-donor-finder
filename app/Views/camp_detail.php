<?php require __DIR__.'/layout.php';layout_head($camp['title']);
$days=(int)((strtotime($camp['camp_date'])-strtotime(date('Y-m-d')))/86400);
$past=$days<0;
$maps='https://www.google.com/maps/search/?api=1&query='.urlencode($camp['location'].', '.$camp['area'].', Mardan, Pakistan');
?>
<p><a class="btn small secondary" href="index.php?page=camps">&larr; Back to Blood Camps</a></p>
<div class="pagehead"><span class="eyebrow dark">BLOOD CAMP<?= $past?' (FINISHED)':'' ?></span>
<h1>🩸 <?=e($camp['title'])?></h1>
<?php if(!empty($camp['description'])):?><p><?=e($camp['description'])?></p><?php endif;?>
</div>

<div class="grid2">
<section class="panel camp-detail-main">
  <h2>Camp ki poori detail</h2>
  <div class="camp-facts">
    <p><strong>📅 Date:</strong> <?=date('l, d F Y',strtotime($camp['camp_date']))?>
      <?= $days===0?' <span class="badge">Today — aaj hai!</span>':($days===1?' <span class="badge">Tomorrow — kal hai!</span>':($days>1?' ('.$days.' days left)':' (finished — ye camp ho chuka hai)')) ?></p>
    <p><strong>🕘 Time:</strong> <?= !empty($camp['camp_time'])?e($camp['camp_time']):'Time organizer se phone par confirm kar lein (neeche contact number diya hai). Aam tor par camp subah shuru hota hai, jaldi pohanchna behtar hai.' ?></p>
    <p><strong>📍 Venue (jagah):</strong> <?=e($camp['location'])?></p>
    <p><strong>🏙️ Area:</strong> <?=e($camp['area'])?>, Mardan</p>
    <?php if(!empty($camp['organizer'])):?><p><strong>👥 Organizer (camp lagane wale):</strong> <?=e($camp['organizer'])?></p><?php endif;?>
    <?php if(!empty($camp['contact_phone'])):?>
    <p><strong>📞 Contact:</strong> <a href="tel:<?=e(preg_replace('/[^0-9+]/','',$camp['contact_phone']))?>"><?=e($camp['contact_phone'])?></a>
      <br><small class="muted">Number par click karein, phone se direct call ho jayegi. Jane se pehle time confirm kar lein.</small></p>
    <?php endif;?>
  </div>
  <p class="camp-actions">
    <?php if(!empty($camp['contact_phone'])):?><a class="btn" href="tel:<?=e(preg_replace('/[^0-9+]/','',$camp['contact_phone']))?>">📞 Call organizer</a><?php endif;?>
    <a class="btn secondary" href="<?=e($maps)?>" target="_blank" rel="noopener">📍 Directions (Google Maps)</a>
    <a class="btn secondary" href="index.php?page=camps">All camps</a>
  </p>
  <h3>Rasta / directions note</h3>
  <p>Camp <strong><?=e($camp['location'])?></strong>, <?=e($camp['area'])?> mein hai. Upar <em>Directions</em> button dabayen to Google Maps mein jagah khul jayegi. Wahan pohanch kar organizer<?= !empty($camp['organizer'])?' ('.e($camp['organizer']).')':'' ?> ke desk par apna naam likhwayen, woh aap ko registration ki taraf le jayenge.</p>
</section>

<section class="panel">
  <h2>Saath kya lana hai?</h2>
  <ul class="camp-list">
    <li>🪪 <strong>CNIC ya student card</strong> — asal card saath layen.</li>
    <li>🍽️ <strong>Khana kha kar ayen</strong> — khali pait khoon na dein, halka khana aur pani pi kar ayen.</li>
    <li>💧 Khoon dene se pehle aur baad mein pani zyada piyen.</li>
    <li>😴 Raat ko neend poori kar ke ayen, thake hue na hon.</li>
  </ul>
  <h2>Kon khoon de sakta hai?</h2>
  <ul class="camp-list">
    <li>Umar <strong>18 se 60 saal</strong> ke darmiyan ho.</li>
    <li>Wazan kam se kam <strong>50 kg</strong> ho.</li>
    <li>Sehat theek ho, bukhar ya koi bemari na ho.</li>
    <li>Aakhri khoon diye hue <strong>90 din</strong> guzar chuke hon.</li>
    <li>Camp par doctor pehle chhota sa check-up karega (blood pressure, khoon ki jaanch) — wohi final faisla karega ke aap khoon de sakte hain ya nahi.</li>
  </ul>
  <p class="muted">Khoon dene mein taqreeban 10–15 minute lagte hain. Aap ka diya khoon hospitalon mein mareezon ki jaan bachata hai. ❤️</p>
  <?php if(!$past):?><p><a class="btn" href="index.php?page=register">Become a Donor</a></p><?php endif;?>
</section>
</div>

<?php if(!empty($otherCamps)):?>
<h2>Doosre ane wale camps</h2>
<div class="camp-grid">
<?php foreach($otherCamps as $c):?>
<article class="camp-card">
  <div class="datebox large"><strong><?=date('d',strtotime($c['camp_date']))?></strong><span><?=date('M Y',strtotime($c['camp_date']))?></span></div>
  <h3><a class="camp-title-link" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>"><?=e($c['title'])?></a></h3>
  <p><strong>Date:</strong> <?=date('l, d F Y',strtotime($c['camp_date']))?></p>
  <p><strong>Venue:</strong> 📍 <?=e($c['location'])?>, <?=e($c['area'])?></p>
  <p><a class="btn small camp-detail-btn" href="index.php?page=camp_detail&id=<?=(int)$c['id']?>">View full details &rarr;</a></p>
</article>
<?php endforeach;?>
</div>
<?php endif;?>
<p style="margin-top:22px"><a class="btn secondary" href="index.php?page=camps">&larr; Back to Blood Camps</a></p>
<?php layout_foot();?>
