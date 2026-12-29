<?php require __DIR__.'/layout.php';layout_head('Manage Camps');?>
<div class="pagehead"><span class="eyebrow dark">ADMIN</span><h1>Manage blood camps</h1></div>
<div class="grid2"><section class="panel"><h2>Add camp</h2>
<form class="form" method="post" action="index.php?page=admin&action=add_camp">
<label>Title<input name="title" required></label><label>Location<input name="location" required></label>
<div class="formgrid"><label>Area<select name="area"><?php foreach(AREAS as $a):?><option><?=e($a)?></option><?php endforeach;?></select></label>
<label>Date<input type="date" name="camp_date" required></label></div>
<label>Organizer<input name="organizer" placeholder="e.g. UET Mardan Blood Society"></label>
<label>Contact phone<input name="contact_phone" placeholder="03xx-xxxxxxx"></label>
<label>Description<input name="description"></label><button class="btn wide" type="submit">Add Camp</button></form></section>
<section><?php foreach($camps as $c):?><article class="camp"><div class="datebox"><strong><?=date('d',strtotime($c['camp_date']))?></strong><span><?=date('M',strtotime($c['camp_date']))?></span></div>
<div><strong><?=e($c['title'])?></strong><br><small><?=e($c['location'])?>, <?=e($c['area'])?> · <?=e($c['camp_date'])?><?php if(!empty($c['organizer'])):?> · <?=e($c['organizer'])?><?php endif;?><?php if(!empty($c['contact_phone'])):?> · <?=e($c['contact_phone'])?><?php endif;?></small><p><?=e($c['description'])?></p>
<form method="post" action="index.php?page=admin&action=delete_camp" onsubmit="return confirm('Delete camp?')"><input type="hidden" name="id" value="<?=(int)$c['id']?>"><button class="btn small danger" type="submit">Delete</button></form></div></article><?php endforeach;?></section></div>
<?php layout_foot();?>
