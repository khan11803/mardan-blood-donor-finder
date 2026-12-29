<?php require __DIR__.'/layout.php';layout_head('Register as Donor');?>
<div class="formwrap"><div class="pagehead"><span class="eyebrow dark">DONOR ACCOUNT</span><h1>Register as a blood donor</h1><p>Create your account. <strong>New donors stay Pending until admin verification</strong> — only Verified donors appear in public search. This stops fake/bot donors.</p></div>
<?php foreach($errors as $err):?><div class="error"><?=e($err)?></div><?php endforeach;?>
<form class="form" method="post" enctype="multipart/form-data" id="regform">
<label>Full name<input name="name" required placeholder="e.g. Ahmed Khan" value="<?=e($old['name'])?>"></label>
<div class="formgrid"><label>Username<input name="username" required value="<?=e($old['username'])?>" placeholder="e.g. ahmed_khan"></label>
<label>Password<input type="password" name="password" required minlength="8"></label></div>
<div class="formgrid"><label>Blood group<select name="blood_group" required><option value="">Select</option><?php foreach(BLOOD_GROUPS as $g):?><option <?=$old['blood_group']===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></label>
<label>Area<select name="area" required><option value="">Select</option><?php foreach(AREAS as $a):?><option <?=$old['area']===$a?'selected':''?>><?=e($a)?></option><?php endforeach;?></select></label></div>
<div class="formgrid"><label>Phone<input name="phone" required placeholder="03xx-xxxxxxx" value="<?=e($old['phone'])?>"></label>
<label>Age<input type="number" name="age" min="18" max="60" required value="<?=e($old['age'])?>"></label></div>
<div class="formgrid"><label>Gender<select name="gender"><option <?=$old['gender']==='Male'?'selected':''?>>Male</option><option <?=$old['gender']==='Female'?'selected':''?>>Female</option></select></label>
<label>Last donation date (empty if never)<input type="date" name="last_donation_date" max="<?=date('Y-m-d')?>" value="<?=e($old['last_donation_date'])?>"></label></div>
<div class="formgrid"><label>Email<input type="email" name="email" value="<?=e($old['email']??'')?>" placeholder="you@example.com"></label>
<label>CNIC last 4 digits only (optional — student card hai to khali chhor dein)<input name="cnic_last4" maxlength="4" pattern="[0-9]{4}" title="Exactly 4 digits, or leave empty" inputmode="numeric" value="<?=e($old['cnic_last4']??'')?>" placeholder="e.g. 1234"></label></div>
<label>ID note for admin (optional)<input name="id_note" value="<?=e($old['id_note']??'')?>" placeholder="e.g. UET student card / shown at blood camp"></label>
<p class="muted">Privacy: full CNIC is never stored — only last 4 digits (optional), only admin can see them. Ek phone number / email / card se sirf ek account banta hai.</p>
<div class="formgrid"><label>CNIC / Student card photo (JPG/PNG, max 2 MB)<input type="file" name="document" id="document" accept="image/jpeg,image/png" required></label>
<label>Your selfie (face clearly visible)<input type="file" name="selfie" id="selfie" accept="image/jpeg,image/png" required></label></div>
<p class="muted" id="facemsg">Selfie face check: photo chunein, system check karega ke chehra hai ya nahi. Ye <strong>face detection</strong> hai (chehra hai ya nahi), pehchan wala face recognition nahi. System khud bhi check karta hai: selfie blank/chhoti ho ya chehra na mile to reject, card ki photo leta hua (landscape) aur saaf honi chahiye, aur wohi selfie/card dusre account par dobara nahi chalegi. Document/selfie sirf admin dekh sakta hai, public kabhi nahi.</p>
<input type="hidden" name="face_detected" id="face_detected" value="unknown">
<input type="hidden" name="selfie_metrics" id="selfie_metrics" value="">
<input type="hidden" name="doc_metrics" id="doc_metrics" value="">
<p class="muted" id="docmsg"></p>
<label>Security check: What is <?=$captcha[0]?> + <?=$captcha[1]?>? <input name="captcha" type="number" required placeholder="Answer"></label>
<button class="btn wide" type="submit">Create Donor Account</button></form></div>
<script>
(function(){
var selfie=document.getElementById('selfie'),doc=document.getElementById('document'),
    msg=document.getElementById('facemsg'),dmsg=document.getElementById('docmsg'),
    hid=document.getElementById('face_detected'),form=document.getElementById('regform');
function mark(input,el,text,ok){
  el.textContent=text;
  el.className=ok?'field-ok':'field-error';
  input.classList.toggle('is-invalid',!ok);
  input.classList.toggle('is-valid',ok);
}
async function checkSelfie(){
  var f=selfie.files[0];if(!f)return true;
  var m=await BDImageMetrics(f);
  document.getElementById('selfie_metrics').value=m?JSON.stringify(m):'';
  var err=window.BDSelfieError?BDSelfieError(m):'';
  if(err){mark(selfie,msg,err,false);hid.value='0';return false;}
  if('FaceDetector' in window){
    try{var bmp=await createImageBitmap(f);var faces=await new FaceDetector().detect(bmp);
      if(faces.length===1){hid.value='1';mark(selfie,msg,'✓ Ek chehra mil gaya — auto verification ke liye theek hai.',true);return true;}
      hid.value='0';mark(selfie,msg,'⚠ Chehra nahi mila ya ek se zyada hain — saaf selfie dein, warna account nahi bane ga.',false);return false;
    }catch(e){hid.value='unknown';}
  } else hid.value='unknown';
  mark(selfie,msg,'✓ Selfie mein chehra wala hissa nazar aya. Admin bhi dekhe ga (Pending ho sakta hai).',true);
  return true;
}
async function checkDoc(){
  var f=doc.files[0];if(!f)return true;
  var m=await BDImageMetrics(f);
  document.getElementById('doc_metrics').value=m?JSON.stringify(m):'';
  var err=window.BDCardError?BDCardError(m):'';
  if(err){mark(doc,dmsg,err,false);return false;}
  mark(doc,dmsg,'✓ Card jaisi photo hai, likhai nazar aa rahi hai.',true);
  return true;
}
selfie.addEventListener('change',checkSelfie);
doc.addEventListener('change',checkDoc);
var submitting=false;
form.addEventListener('submit',async function(ev){
  if(submitting)return;
  ev.preventDefault();
  if(window.BDValidateForm&&!BDValidateForm(form))return; // live laal walay pehle theek karo
  var okS=await checkSelfie(),okD=await checkDoc();
  if(!okS){selfie.focus();return;}
  if(!okD){doc.focus();return;}
  submitting=true;form.submit();
});
})();
</script>
<?php layout_foot();?>
