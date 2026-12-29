<?php
function e($v): string {return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function flash(string $m): void {$_SESSION['flash']=$m;}
function validPhone(string $p): bool {return normalizePhone($p)!=='';}
function normalizePhone(string $p): string {
  $d=preg_replace('/\D/','',$p);
  if(str_starts_with($d,'92')&&strlen($d)===12)$d='0'.substr($d,2);
  if(!preg_match('/^03\d{9}$/',$d))return '';
  // Asal Pakistani network prefixes: 030x-034x (Jazz/Zong/Ufone/Telenor) + 0355 (SCO).
  // 0350-0354, 0356-0399 kisi network ke nahi - reject (maslan 0399...).
  $prefix=(int)substr($d,0,4);
  if(!(($prefix>=300&&$prefix<=349)||$prefix===355))return '';
  // Reject fake numbers: same digit 7+ times in a row (0300-0000071)
  // or a long counting sequence (0123456789 / 9876543210).
  if(preg_match('/(\d)\1{5,}/',$d))return ''; // 0300-0000072, 0300-0000071
  if(preg_match('/01234567|12345678|23456789|98765432|87654321|76543210|34567890/',$d))return '';
  $sub=substr($d,3); // subscriber part: all-same / counting / repeated pair = fake
  if(preg_match('/^(\d)\1+$/',$sub))return '';
  if(preg_match('/^(\d\d)(\1)+(\d)?$/',$sub))return ''; // 1212121
  if(count(array_unique(str_split($d)))<4)return ''; // sirf 2-3 alag digits = fake
  return $d;
}
function validRealName(string $name): bool {
  $name=trim(preg_replace('/\s+/',' ',$name));
  if(strlen($name)<5||strlen($name)>60)return false;
  if(!preg_match('/^[A-Za-z ]+$/',$name))return false; // letters and spaces only
  $words=explode(' ',$name);
  if(count($words)<2)return false; // FULL name: first + last (JJQ / Ahmed alone reject)
  foreach($words as $w){
    $lw=strtolower($w);
    if(strlen($w)<2)return false;
    if(preg_match('/(.)\1/i',$w)&&strlen($w)<=3&&!in_array($lw,['ullah','allah'],true)) {
      // short word with doubled letter like JJQ is already caught by vowel rule;
      // keep this only as extra guard for e.g. Aab
      if(!preg_match('/[aeiou]/i',$w))return false;
    }
    if(preg_match('/(.)\1\1/i',$w))return false;        // JJJ, AAA
    if(preg_match('/[^aeiou]{4,}/i',str_ireplace('y','a',$w)))return false; // jkbkh (Chaudhry/Ashraf theek)
    if(preg_match('/[aeiou]{3,}/i',$w))return false;     // tfuuu
    if(preg_match_all('/(.)\1/i',$w)>=2)return false;    // tfuuyfyuff (uu+ff); Muhammad/Allah mein ek hai
    if(preg_match('/[^aeiou]y[^aeiou]/i',$w))return false; // fyuff (Ilyas/Maryam theek hain)
    $rare=0;foreach(['hc','cb','iw','tf','fy','yf','jq','qj','xz','zx','vx','qx','uu','ii','yy','hh','ww','kk','jj','vv','xx','zz','qq'] as $rb)
      if(str_contains($lw,$rb))$rare++;
    if($rare>=2)return false;                             // tf+uu+fy jaisi keyboard gibberish
    $vowels=preg_match_all('/[aeiou]/i',$w);
    if(strlen($w)>=4&&($vowels/strlen($w)<0.2||$vowels/strlen($w)>0.7))return false;
    if(!preg_match('/[aeiou]/i',$w)&&!in_array($lw,['ul','al','bin','ibn','md'],true))return false;
    // keyboard gibberish: qwerty/asdf/zxcv rows typed in order
    foreach(['qwerty','asdf','zxcv','qwer','asdfgh','hjkl'] as $row)
      if(str_contains($lw,$row))return false;
  }
  return true;
}
function validUsername(string $u): bool {
  $u=trim($u);
  if(strlen($u)<5||strlen($u)>30)return false;             // kam se kam 5 (ahmed_khan)
  if(!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/',$u))return false;
  $alpha=strtolower(preg_replace('/[^A-Za-z]/','',$u));
  if(strlen($alpha)<4||!preg_match('/[aeiou]/',$alpha))return false;
  if(preg_match('/[^aeiou]{4,}/',str_replace('y','a',$alpha)))return false;
  if(preg_match('/[aeiou]{3,}/',$alpha))return false;
  if(preg_match_all('/(.)\1/',$alpha)>=2)return false;
  if(preg_match('/[^aeiou]y[^aeiou]/',$alpha))return false;
  $rare=0;foreach(['hc','cb','iw','tf','fy','yf','jq','qj','xz','zx','vx','qx','uu','ii','yy','hh','ww','kk','jj','vv','xx','zz','qq'] as $rb)
    if(str_contains($alpha,$rb))$rare++;
  if($rare>=2)return false;                                // ihcbiwe (hc+cb+iw)
  foreach(['qwerty','asdf','zxcv','qwer','asdfgh','hjkl'] as $row)
    if(str_contains($alpha,$row))return false;
  $v=preg_match_all('/[aeiou]/',$alpha);
  if(strlen($alpha)>=5&&($v/strlen($alpha)<0.18||$v/strlen($alpha)>0.72))return false;
  return true;
}
function makeCaptcha(): array { $a=random_int(2,9);$b=random_int(2,9);$_SESSION['captcha_answer']=$a+$b;return [$a,$b]; }
function checkCaptcha(): bool { $ok=isset($_SESSION['captcha_answer'])&&(int)($_POST['captcha']??-1)===(int)$_SESSION['captcha_answer']; unset($_SESSION['captcha_answer']); return $ok; }
function rateLimited(string $key,int $max=5,int $window=600): bool { $now=time();$_SESSION[$key]=array_values(array_filter($_SESSION[$key]??[],fn($t)=>$t>$now-$window)); if(count($_SESSION[$key])>=$max)return true; $_SESSION[$key][]=$now; return false; }
function currentUser(): ?array {return $_SESSION['user']??null;}
function requireRole(string $role): array { $u=currentUser(); if(!$u||$u['role']!==$role){header('Location: index.php?page=login');exit;} return $u; }
function validateDonor(array $in): array {
  $errors=[];
  if(!validRealName($in['name']??''))$errors[]='Please enter your real full name.';
  if(!in_array($in['blood_group']??'',BLOOD_GROUPS,true))$errors[]='Select a valid blood group.';
  if(!in_array($in['area']??'',AREAS,true))$errors[]='Select a valid area.';
  if(!validPhone($in['phone']??''))$errors[]='Please enter a correct mobile number.';
  if(!empty($in['email'])&&!filter_var($in['email'],FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
  $cnic=trim($in['cnic_last4']??''); if($cnic!==''&&!preg_match('/^\d{4}$/',$cnic))$errors[]='CNIC last 4 digits must be exactly 4 numbers.';
  $age=(int)($in['age']??0); if($age<18||$age>60)$errors[]='Donor age must be between 18 and 60.';
  if(!empty($in['last_donation_date'])&&$in['last_donation_date']>date('Y-m-d'))$errors[]='Last donation date cannot be in the future.';
  return $errors;
}

// ---- System image checks (GD): photo asli hai ya blank/icon, card jaisi hai ya nahi ----
// NOTE: ye face DETECTION hai (chehra hai ya nahi, browser se), face RECOGNITION nahi.
function gdAvailable(bool $isJpg=true): bool {
  // XAMPP par GD band ho sakta hai, ya GD ho lekin JPEG support na ho -
  // pehle check karo, warna Fatal error aa kar registration ruk jati hai.
  $need=[$isJpg?'imagecreatefromjpeg':'imagecreatefrompng','imagesx','imagesy',
         'imagecreatetruecolor','imagecopyresampled','imagecolorat','imagedestroy'];
  foreach($need as $fn)if(!function_exists($fn))return false;
  return true;
}
function analyzeImage(string $path,bool $isJpg): ?array {
  $size=@getimagesize($path);
  if(!$size||empty($size[0])||empty($size[1]))return null;
  $fallback=['w'=>(int)$size[0],'h'=>(int)$size[1],'ahash'=>'','std'=>null,
             'colors'=>null,'edge_ratio'=>null,'gd'=>false,'skin'=>null,'skin_center'=>null,
             'green'=>null,'blue'=>null,'bright'=>null,'dark'=>null,'text_rows'=>null,
             'bytes'=>(int)@filesize($path)];
  if(!gdAvailable($isJpg))return $fallback; // GD nahi: sirf size/type check, pixel check skip
  $im=$isJpg?@imagecreatefromjpeg($path):@imagecreatefrompng($path);
  if(!$im)return $fallback; // GD photo na khol sake to bhi registration na ruke, admin dekhega
  $w=imagesx($im);$h=imagesy($im);
  // Average hash (16x16=256 bit): same photo resize/crop/brightness ho to bhi qareeb rehta hai,
  // dusre bande ki photo se farq bara hota hai. (Card par threshold sakht hai kyunkay
  // saare CNIC ek jaise dikhte hain - wahan sirf taqreeban bilkul same photo rukti hai.)
  $small=@imagecreatetruecolor(16,16);
  if(!$small){imagedestroy($im);return $fallback;}
  imagecopyresampled($small,$im,0,0,0,0,16,16,$w,$h);
  $grays=[];for($y=0;$y<16;$y++)for($x=0;$x<16;$x++){$c=imagecolorat($small,$x,$y);$grays[]=(int)((($c>>16)&255)*0.299+(($c>>8)&255)*0.587+($c&255)*0.114);}
  $avg=array_sum($grays)/256;$bits='';foreach($grays as $g)$bits.=$g>=$avg?'1':'0';
  $ahash='';for($i=0;$i<256;$i+=4)$ahash.=dechex(bindec(substr($bits,$i,4)));
  imagedestroy($small);
  // Sampled stats: blank/single-color, rangon ki variety, text jaisi edges
  $step=max(1,(int)(min($w,$h)/120));$vals=[];$buckets=[];$edges=0;$samples=0;$prev=null;
  $skin=0;$skinC=0;$centerN=0;$green=0;$blue=0;$bright=0;$dark=0;$rowDark=[];$n=0;
  for($y=0;$y<$h;$y+=$step){$prev=null;$rd=0;$rowN=0;for($x=0;$x<$w;$x+=$step){
    $c=imagecolorat($im,$x,$y);$r=($c>>16)&255;$g=($c>>8)&255;$b=$c&255;
    $lum=(int)($r*0.299+$g*0.587+$b*0.114);$vals[]=$lum;$n++;$rowN++;
    $sat=max($r,$g,$b)-min($r,$g,$b);
    $buckets[($r>>5).'-'.($g>>5).'-'.($b>>5)]=1;
    $isSkin=($r>95&&$g>40&&$b>20&&$r>$g&&$r>$b&&($r-$b)>15&&($r-$g)>5&&$sat>15&&$sat<160);
    if($isSkin)$skin++;
    if($x>=$w*0.25&&$x<=$w*0.75&&$y>=$h*0.08&&$y<=$h*0.80){$centerN++;if($isSkin)$skinC++;}
    if($g>$r+30&&$g>$b+15&&$g>60)$green++;
    if($b>$r+35&&$b>$g+18&&$b>80)$blue++;
    if($lum>165&&$sat<110)$bright++;
    if($lum<80){$dark++;$rd++;}
    if($prev!==null){$samples++;if(abs($lum-$prev)>35)$edges++;}
    $prev=$lum;
  }$rowDark[]=$rowN?$rd/$rowN:0;}
  $textRows=count(array_filter($rowDark,fn($f)=>$f>=0.02&&$f<=0.45))/max(1,count($rowDark));
  $mean=array_sum($vals)/max(1,count($vals));$var=0;foreach($vals as $v)$var+=($v-$mean)**2;
  $std=sqrt($var/max(1,count($vals)));
  imagedestroy($im);
  return ['w'=>$w,'h'=>$h,'ahash'=>str_pad($ahash,64,'0',STR_PAD_LEFT),'std'=>$std,
          'colors'=>count($buckets),'edge_ratio'=>$samples?$edges/$samples:0,
          'skin'=>$n?$skin/$n:0,'skin_center'=>$centerN?$skinC/$centerN:0,
          'green'=>$n?$green/$n:0,'blue'=>$n?$blue/$n:0,'bright'=>$n?$bright/$n:0,
          'dark'=>$n?$dark/$n:0,'text_rows'=>$textRows,
          'gd'=>true,'bytes'=>(int)@filesize($path)];
}
function hammingHex(string $a,string $b): int {
  if(strlen($a)!==strlen($b)||$a==='')return 999;$d=0;
  for($i=0;$i<strlen($a);$i++)$d+=substr_count(decbin(hexdec($a[$i])^hexdec($b[$i])),'1');
  return $d;
}
function checkSelfieImage(array $a): ?string {
  if($a['w']<200||$a['h']<200)return 'Please upload a clear selfie photo of your face. (Photo boht chhoti hai.)';
  if($a['w']>$a['h']*1.25)return 'Please upload a clear selfie photo of your face. (Selfie khari/square photo dein, leta hua landscape nahi.)';
  if(($a['bytes']??0)>0&&$a['bytes']<12000)return 'Please upload a clear selfie photo of your face. (Ye blank ya ek rang ki tasveer lagti hai.)';
  if(!empty($a['gd'])&&($a['std']<8||$a['colors']<8))return 'Please upload a clear selfie photo of your face. (Ye blank ya ek rang ki tasveer lagti hai.)';
  if(!empty($a['gd'])&&(($a['green']??0)>0.45||($a['blue']??0)>0.55))return 'Please upload a clear selfie photo of your face. (Ye manzar/scenery lagta hai, selfie nahi.)';
  if(!empty($a['gd'])&&(($a['skin_center']??0)<0.06||($a['skin']??0)<0.035))return 'Please upload a clear selfie photo of your face. (Tasveer ke beech mein chehra nazar nahi aya.)';
  return null;
}
function checkDocumentImage(array $a): ?string {
  if($a['w']<400||$a['h']<250)return 'Please upload a clear photo of your CNIC or student card. (Photo boht chhoti hai.)';
  if($a['w']<=$a['h'])return 'Please upload a clear photo of your CNIC or student card. (Card leta hua / landscape photo dein.)';
  if(($a['bytes']??0)>0&&$a['bytes']<12000)return 'Please upload a clear photo of your CNIC or student card. (Ye blank ya ek rang ki tasveer lagti hai.)';
  if(!empty($a['gd'])&&($a['std']<8||$a['colors']<8))return 'Please upload a clear photo of your CNIC or student card. (Ye blank ya ek rang ki tasveer lagti hai.)';
  if(!empty($a['gd'])&&(($a['green']??0)>0.40||($a['blue']??0)>0.50))return 'Please upload a clear photo of your CNIC or student card. (Ye manzar/scenery lagta hai, card nahi.)';
  if(!empty($a['gd'])&&($a['bright']??0)<0.22)return 'Please upload a clear photo of your CNIC or student card. (Card nazar nahi aya, qareeb se poora frame bhar kar photo lein.)';
  if(!empty($a['gd'])&&(($a['text_rows']??0)<0.20||$a['edge_ratio']<0.008||($a['dark']??0)<0.015))return 'Please upload a clear photo of your CNIC or student card. (Card par likhai nazar nahi aa rahi.)';
  return null;
}
function validateUpload(array $f,string $label): array {
  if(empty($f['tmp_name'])||($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return [null,"$label photo is required for auto verification."];
  if(($f['error']??1)!==UPLOAD_ERR_OK)return [null,"$label upload failed. Try again."];
  if(($f['size']??0)>2*1024*1024)return [null,"$label photo must be under 2 MB."];
  $head=file_get_contents($f['tmp_name'],false,null,0,8);
  $isJpg=str_starts_with($head,"\xFF\xD8\xFF"); $isPng=str_starts_with($head,"\x89PNG\r\n\x1a\n");
  if(!$isJpg&&!$isPng)return [null,"$label must be a real JPG or PNG image."];
  if(!@getimagesize($f['tmp_name']))return [null,"$label image is damaged or not a real image."];
  $info=analyzeImage($f['tmp_name'],$isJpg);
  if(!$info)return [null,"$label image is damaged or not a real image."];
  return [['tmp'=>$f['tmp_name'],'ext'=>$isJpg?'jpg':'png','hash'=>hash_file('sha256',$f['tmp_name'])]+$info,null];
}
function storeUpload(array $u,string $kind): string {
  $dir=__DIR__.'/../../uploads/private'; if(!is_dir($dir))mkdir($dir,0770,true);
  $name=$kind.'_'.bin2hex(random_bytes(16)).'.'.$u['ext'];
  if(!move_uploaded_file($u['tmp'],$dir.'/'.$name))throw new RuntimeException('Could not save uploaded photo.');
  return $name;
}
function homeController(): void {
  $stats=Donor::stats();$byGroup=Donor::byGroup();$requests=array_slice(BloodRequest::open(),0,5);
  $open=BloodRequest::openCount();$camps=array_slice(BloodCamp::upcoming(),0,3);$units=DonationHistory::totalUnits();
  require __DIR__.'/../Views/home.php';
}
function searchController(): void {
  $group=$_GET['blood_group']??'';$area=$_GET['area']??'';$compatible=isset($_GET['compatible']);
  $sort=in_array($_GET['sort']??'exact',['exact','age','name','rested'],true)?($_GET['sort']??'exact'):'exact';
  $page=max(1,(int)($_GET['p']??1));$results=null;$total=0;$pages=1;
  if($group!==''&&in_array($group,BLOOD_GROUPS,true)){
    $r=Donor::search($group,in_array($area,AREAS,true)?$area:'',$compatible,$page,$sort,12);
    $results=$r['rows'];$total=$r['total'];$pages=$r['pages'];
  }
  require __DIR__.'/../Views/search.php';
}
function registerController(): void {
  $errors=[];$old=['name'=>'','blood_group'=>'','area'=>'','phone'=>'','age'=>'','gender'=>'Male','last_donation_date'=>'','username'=>'','email'=>'','cnic_last4'=>'','id_note'=>''];
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $old=array_merge($old,array_intersect_key($_POST,$old));$errors=validateDonor($old);
    $username=trim($old['username']);$password=$_POST['password']??'';
    if(!validUsername($username))$errors[]='Username asal naam jaisa rakhein, kam se kam 5 characters, letter se shuru, sirf letters/numbers/underscore. (maslan ahmed_khan)';
    if(strlen($password)<8)$errors[]='Password must be at least 8 characters.';
    if(User::findByUsername($username))$errors[]='Username already taken.';
    if(!checkCaptcha())$errors[]='Captcha answer is wrong. Please solve the new question.';
    if(rateLimited('register_attempts'))$errors[]='Too many registration attempts. Please wait 10 minutes.';
    $old['phone']=normalizePhone($old['phone'])?:$old['phone'];
    if(validPhone($old['phone'])&&Donor::phoneExists(normalizePhone($old['phone'])))$errors[]='An account with this phone number already exists. Please login.';
    if(!empty($old['email'])&&Donor::emailExists(trim($old['email'])))$errors[]='An account with this email already exists. Please login.';
    [$doc,$docErr]=validateUpload($_FILES['document']??[],'CNIC/student card');
    [$selfie,$selfieErr]=validateUpload($_FILES['selfie']??[],'Selfie');
    if($docErr)$errors[]=$docErr; if($selfieErr)$errors[]=$selfieErr;
    // System khud tasveer check karta hai (admin se pehle)
    $face=$_POST['face_detected']??'unknown';
    if(!$selfieErr&&($e=checkSelfieImage($selfie)))$errors[]=$e;
    if(!$selfieErr&&$face==='0')$errors[]='Please upload a clear selfie photo of your face. (Chehra nazar nahi aya.)';
    if(!$docErr&&($e=checkDocumentImage($doc)))$errors[]=$e;
    // Browser canvas metrics (GD band ho tab bhi browser tasveer parh sakta hai):
    // blank/ek-rang, card par likhai edges, selfie mein skin/chehra hissa.
    $sm=json_decode($_POST['selfie_metrics']??'',true); $dm=json_decode($_POST['doc_metrics']??'',true);
    if(!$selfieErr&&is_array($sm)){
      if(($sm['std']??99)<8||($sm['colors']??99)<8)$errors[]='Please upload a clear selfie photo of your face. (Ye blank ya ek rang ki tasveer hai.)';
      elseif(($sm['green']??0)>0.45||($sm['blue']??0)>0.55)$errors[]='Please upload a clear selfie photo of your face. (Ye manzar/scenery lagta hai, selfie nahi.)';
      elseif(isset($sm['skinCenter'])&&((float)$sm['skinCenter']<0.06||(float)($sm['skin']??0)<0.035))$errors[]='Please upload a clear selfie photo of your face. (Tasveer ke beech mein chehra nazar nahi aya.)';
    }
    if(!$docErr&&is_array($dm)){
      if(($dm['std']??99)<8||($dm['colors']??99)<8)$errors[]='Please upload a clear photo of your CNIC or student card. (Ye blank ya ek rang ki tasveer hai.)';
      elseif(($dm['green']??0)>0.40||($dm['blue']??0)>0.50)$errors[]='Please upload a clear photo of your CNIC or student card. (Ye manzar/scenery lagta hai, card nahi.)';
      elseif(isset($dm['bright'])&&(float)$dm['bright']<0.22)$errors[]='Please upload a clear photo of your CNIC or student card. (Card nazar nahi aya, qareeb se photo lein.)';
      elseif(isset($dm['textRows'])&&((float)$dm['textRows']<0.20||(float)($dm['edge']??0)<0.008||(float)($dm['dark']??0)<0.015))$errors[]='Please upload a clear photo of your CNIC or student card. (Card par likhai nazar nahi aa rahi.)';
    }
    if(!$docErr&&!$selfieErr&&$doc['hash']===$selfie['hash'])
      $errors[]='Selfie aur card ki photo alag alag honi chahiye. Ek hi photo dono jagah nahi chalegi.';
    elseif(!$docErr&&!$selfieErr&&$doc['ahash']!==''&&hammingHex($doc['ahash'],$selfie['ahash'])<=20)
      $errors[]='Selfie aur card ki photo alag alag honi chahiye. Please upload a clear selfie photo of your face.';
    // One account per person: exact duplicate + resized/cropped duplicate (average hash)
    // system khud direct reject karta hai, admin tak jata hi nahi.
    if(!$docErr&&!$selfieErr){
      $dup=Donor::documentHashExists($doc['hash'])||Donor::documentHashExists($selfie['hash']);
      if(!$dup)foreach(Donor::allImageAhashes() as $pair){
        // selfie: resize/crop wali same selfie bhi rukti hai (<=20/256)
        // document: sirf taqreeban bilkul same card photo rukti hai (<=6/256)
        if(($pair['selfie']&&hammingHex($selfie['ahash'],$pair['selfie'])<=20)
        ||($pair['doc']&&hammingHex($doc['ahash'],$pair['doc'])<=6)
        ||($pair['doc']&&hammingHex($selfie['ahash'],$pair['doc'])<=6)
        ||($pair['selfie']&&hammingHex($doc['ahash'],$pair['selfie'])<=6)){$dup=true;break;}
      }
      if($dup)$errors[]='This selfie/document is already used by another account. Please login.';
    }
    $old['cnic_last4']=trim($old['cnic_last4']??''); $old['email']=trim($old['email']??'');
    if(!$errors){
      // Auto-verify score: system khud check karta hai, admin sirf shak walay dekhta hai
      $score=0;$reasons=[];
      $score+=20;$reasons[]='✓ captcha pass';
      $score+=15;$reasons[]='✓ phone number ok';
      $score+=10;$reasons[]='✓ age 18-60 ok';
      // Document (25): card jaisi shape/size + likhai jaisi detail
      $score+=10;$reasons[]='✓ card photo size/shape ok';
      if(empty($doc['gd'])&&is_array($dm)&&($dm['edge']??0)>=0.02){$score+=15;$reasons[]='✓ browser check: card par likhai/detail nazar ayi';}
      elseif(empty($doc['gd'])){$score+=5;$reasons[]='card check GD band, admin dekhega';}
      elseif($doc['edge_ratio']>=0.02){$score+=15;$reasons[]='✓ card par likhai/detail nazar ayi';}
      elseif($doc['edge_ratio']>=0.008){$score+=10;$reasons[]='card detail kam hai';}
      else{$score+=5;$reasons[]='card detail boht kam hai';}
      // Selfie (30): chehra (browser face detection) + photo quality
      if($face==='1'){$score+=20;$reasons[]='✓ selfie mein chehra mila';$old['face_detected']=1;}
      else{$score+=5;$reasons[]='chehra check browser mein nahi hua, admin dekhega';$old['face_detected']=null;}
      if(empty($selfie['gd'])&&is_array($sm)&&($sm['std']??0)>=20&&($sm['colors']??0)>=40){$score+=10;$reasons[]='✓ browser check: selfie saaf bari photo hai';}
      elseif(empty($selfie['gd'])){$score+=3;$reasons[]='selfie check GD band, admin dekhega';}
      elseif($selfie['w']>=400&&$selfie['h']>=400&&$selfie['std']>=20&&$selfie['colors']>=40){$score+=10;$reasons[]='✓ selfie saaf bari photo hai';}
      elseif($selfie['std']>=12&&$selfie['colors']>=20){$score+=6;$reasons[]='selfie quality theek hai';}
      else{$score+=3;$reasons[]='selfie quality kam hai';}
      $dup=false; // duplicate upar hi direct reject ho chuka hai
      $old['document_hash']=$doc['hash'];$old['selfie_hash']=$selfie['hash'];
      $old['document_ahash']=$doc['ahash'];$old['selfie_ahash']=$selfie['ahash'];
      $old['auto_score']=$score;
      $browserOk=is_array($sm)&&is_array($dm)&&($sm['std']??0)>=12&&($dm['edge']??0)>=0.008;
      $auto=$score>=90&&!$dup&&$face==='1'&&((!empty($doc['gd'])&&!empty($selfie['gd']))||$browserOk);
      $old['verification_status']=$auto?'verified':'pending';
      $reason=($auto?'Auto-verified: ':'Pending admin review: ').implode(', ',$reasons)." (score $score/100)";
      // Column VARCHAR(255) hai - lambi reason par DB error se registration na ruke
      $old['verification_reason']=function_exists('mb_substr')?mb_substr($reason,0,250):substr($reason,0,250);
      $old['document_path']=storeUpload($doc,'doc');$old['selfie_path']=storeUpload($selfie,'selfie');
      db()->beginTransaction();
      try{$uid=User::create($username,$password,'donor');$old['is_available']=1;Donor::create($old,$uid);db()->commit();}
      catch(Throwable $ex){db()->rollBack();throw $ex;}
      $_SESSION['user']=['id'=>$uid,'username'=>$username,'role'=>'donor'];
      flash(($old['verification_status']==='verified'?'Auto-verified! System checks pass (score '.$old['auto_score'].'/100). You now appear in public search with a Verified badge.':'Account created. Auto score '.$old['auto_score'].'/100 — profile PENDING admin verification, public search mein abhi nahi dikhenge.').' Checks: '.implode(', ',$reasons).'.');
      header('Location: index.php?page=profile');exit;
    }
  }
  $captcha=makeCaptcha();
  require __DIR__.'/../Views/register.php';
}
function registerRequesterController(): void {
  $errors=[];$old=['username'=>''];
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??'');$password=$_POST['password']??'';$old['username']=$username;
    if(!validUsername($username))$errors[]='Username asal naam jaisa rakhein, kam se kam 5 characters, letter se shuru, sirf letters/numbers/underscore. (maslan ahmed_khan)';
    if(strlen($password)<8)$errors[]='Password must be at least 8 characters.';
    if(User::findByUsername($username))$errors[]='Username already taken.';
    if(!$errors){$uid=User::create($username,$password,'requester');$_SESSION['user']=['id'=>$uid,'username'=>$username,'role'=>'requester'];flash('Requester account ready. Post and track your blood requests.');header('Location: index.php?page=my_requests');exit;}
  }
  require __DIR__.'/../Views/register_requester.php';
}
function requestController(): void {
  $errors=[];$old=['patient_name'=>'','blood_group'=>'','area'=>'','hospital'=>'','contact_phone'=>'','units_needed'=>1,'urgency'=>'urgent','needed_by'=>'','note'=>''];
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $old=array_merge($old,array_intersect_key($_POST,$old));
    if(!validRealName($old['patient_name']))$errors[]='Please enter your real full name.';
    if(!in_array($old['blood_group'],BLOOD_GROUPS,true))$errors[]='Select a valid blood group.';
    if(!in_array($old['area'],AREAS,true))$errors[]='Select a valid area.';
    if(strlen(trim($old['hospital']))<3)$errors[]='Hospital name is required.';
    if(!validPhone($old['contact_phone']))$errors[]='Please enter a correct mobile number.';
    if((int)$old['units_needed']<1||(int)$old['units_needed']>10)$errors[]='Units needed must be between 1 and 10.';
    if(!in_array($old['urgency'],['normal','urgent','critical'],true))$errors[]='Select urgency.';
    if(!$errors){
      $u=currentUser();$uid=($u&&$u['role']==='requester')?(int)$u['id']:null;
      $id=BloodRequest::create($old,$uid);
      $notified=Notification::createForMatches($id,$old);
      flash("Blood request posted. $notified matching eligible donor(s) notified in the system.");
      header('Location: index.php?page=request_detail&id='.$id);exit;
    }
  }
  require __DIR__.'/../Views/request_form.php';
}
function requestsController(): void {$requests=BloodRequest::open();require __DIR__.'/../Views/requests.php';}
function requestDetailController(): void {
  $request=BloodRequest::find((int)($_GET['id']??0));
  if(!$request){http_response_code(404);echo '<h1>Request not found</h1>';return;}
  $matches=Donor::matching($request['blood_group'],'',20);
  $areaMatches=Donor::matching($request['blood_group'],$request['area'],20);
  require __DIR__.'/../Views/request_detail.php';
}
function myRequestsController(): void {
  $u=requireRole('requester');$requests=BloodRequest::forRequester((int)$u['id']);
  require __DIR__.'/../Views/my_requests.php';
}
function campsController(): void {$camps=BloodCamp::upcoming();$pastCamps=BloodCamp::past();require __DIR__.'/../Views/camps.php';}
function campDetailController(): void {
  $camp=BloodCamp::find((int)($_GET['id']??0));
  if(!$camp){http_response_code(404);echo '<h1>Camp not found</h1><p><a href="index.php?page=camps">Back to Blood Camps</a></p>';return;}
  $otherCamps=array_values(array_filter(BloodCamp::upcoming(),fn($c)=>(int)$c['id']!==(int)$camp['id']));
  require __DIR__.'/../Views/camp_detail.php';
}
function loginController(): void {
  $error='';
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=User::findByUsername(trim($_POST['username']??''));
    if($user&&User::checkPassword($user,$_POST['password']??'')){
      session_regenerate_id(true);
      $_SESSION['user']=['id'=>(int)$user['id'],'username'=>$user['username'],'role'=>$user['role']];
      if($user['role']==='admin')$_SESSION['admin']=$user['username']; else unset($_SESSION['admin']);
      $dest=$user['role']==='admin'?'admin':($user['role']==='donor'?'profile':'my_requests');
      header('Location: index.php?page='.$dest);exit;
    }
    $error='Invalid username or password.';
  }
  require __DIR__.'/../Views/login.php';
}
function profileController(): void {
  $u=requireRole('donor');$donor=Donor::findByUser((int)$u['id']);$errors=[];
  if(!$donor){echo '<h1>Donor profile not found</h1>';return;}
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=$_POST['action']??'update';
    if($action==='toggle'){ $donor['is_available']=$donor['is_available']?0:1; Donor::update((int)$donor['id'],$donor); flash($donor['is_available']?'You are now Available for donation.':'You are now marked Unavailable.'); }
    elseif($action==='history'){
      $date=$_POST['donation_date']??'';$hospital=trim($_POST['hospital']??'');$units=max(1,min(3,(int)($_POST['units']??1)));
      if(!$date||$date>date('Y-m-d'))$errors[]='Valid donation date required.';
      if(strlen($hospital)<3)$errors[]='Hospital required.';
      if(!$errors){DonationHistory::add((int)$donor['id'],$date,$hospital,$units);flash('Donation added to your history. You will be eligible again after 90 days.');}
    } elseif($action==='read'){ Notification::markRead((int)$_POST['id'],(int)$donor['id']); }
    else {
      $data=array_merge($donor,array_intersect_key($_POST,array_flip(['name','blood_group','area','phone','age','gender','last_donation_date'])));
      $data['is_available']=isset($_POST['is_available'])?1:0;$errors=validateDonor($data);
      if(validPhone($data['phone']??'')&&Donor::phoneExists(normalizePhone($data['phone']),(int)$donor['id']))$errors[]='An account with this phone number already exists. Please login.';
      $data['phone']=normalizePhone($data['phone']??'')?:$data['phone'];
      if(!$errors){Donor::update((int)$donor['id'],$data);flash('Profile updated.');}
    }
    if(!$errors){header('Location: index.php?page=profile');exit;}
    $donor=Donor::findByUser((int)$u['id']);
  }
  $history=DonationHistory::forDonor((int)$donor['id']);
  $notifications=Notification::forDonor((int)$donor['id']);
  $unread=Notification::unread((int)$donor['id']);
  $matching=BloodRequest::matchingOpenForDonor($donor);
  require __DIR__.'/../Views/donor_profile.php';
}
function reportDonorController(): void {
  if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=search');exit;}
  $id=(int)($_POST['donor_id']??0);$reason=trim($_POST['reason']??'');$name=trim($_POST['reporter_name']??'');
  if(!$id||!Donor::find($id)){$_SESSION['flash']='Donor not found.';header('Location: index.php?page=search');exit;}
  if(strlen($reason)<5){flash('Please write a short reason for the report.');header('Location: index.php?page=search');exit;}
  if(rateLimited('report_attempts',10,600)){flash('Too many reports. Please wait a few minutes.');header('Location: index.php?page=search');exit;}
  $c=DonorReport::add($id,$name,$reason);
  flash($c>=3?'Thank you. This donor has 3+ reports and is hidden until admin review.':'Thank you. Your report has been sent to the admin.');
  header('Location: index.php?page=search');exit;
}
function adminDocumentController(): void {
  requireAdmin();$d=Donor::find((int)($_GET['id']??0));$type=$_GET['type']??'doc';
  $name=$d?($type==='selfie'?$d['selfie_path']:$d['document_path']):null;
  if(!$name){http_response_code(404);echo 'No document uploaded.';return;}
  $path=__DIR__.'/../../uploads/private/'.basename($name);
  if(!is_file($path)){http_response_code(404);echo 'Document file missing.';return;}
  header('Content-Type: '.(str_ends_with($name,'.png')?'image/png':'image/jpeg'));
  header('Content-Disposition: inline; filename="donor-'.$type.'"');
  readfile($path);exit;
}
function requireAdmin(): void {requireRole('admin');}
function adminController(): void {
  requireAdmin();$action=$_GET['action']??'dashboard';
  if($_SERVER['REQUEST_METHOD']==='POST'){
    if($action==='delete_donor')Donor::delete((int)$_POST['id']);
    if($action==='delete_request')BloodRequest::delete((int)$_POST['id']);
    if($action==='request_status'&&in_array($_POST['status'],['open','fulfilled','closed'],true))BloodRequest::setStatus((int)$_POST['id'],$_POST['status']);
    if($action==='delete_camp')BloodCamp::delete((int)$_POST['id']);
    if($action==='verify_donor'&&in_array($_POST['status']??'',['verified','rejected','pending'],true)){
      $did=(int)$_POST['id'];$newStatus=$_POST['status'];$note=trim($_POST['admin_note']??'');
      $before=Donor::find($did);
      Donor::setVerification($did,$newStatus,$note);
      if($before&&($before['verification_status']??'')!==$newStatus){
        if($newStatus==='verified')Notification::createForDonor($did,'Account approved ✓','Your account is approved, you are now verified and visible in search.');
        elseif($newStatus==='rejected')Notification::createForDonor($did,'Account not approved','Your donor account was not approved by admin and will not appear in search.'.($note!==''?' Admin note: '.$note:' Please contact admin if this is a mistake.'));
      }
    }
    if($action==='review_report')DonorReport::markReviewed((int)$_POST['id']);
    if($action==='add_camp'){
      $d=['title'=>trim($_POST['title']??''),'location'=>trim($_POST['location']??''),'area'=>$_POST['area']??'','camp_date'=>$_POST['camp_date']??'','description'=>trim($_POST['description']??''),'organizer'=>trim($_POST['organizer']??''),'contact_phone'=>normalizePhone($_POST['contact_phone']??'')];
      if(strlen($d['title'])>=3&&strlen($d['location'])>=3&&in_array($d['area'],AREAS,true)&&$d['camp_date']&&$d['camp_date']>=date('Y-m-d'))BloodCamp::create($d);
    }
    flash('Done.');
    $dest=$action==='verify_donor'?'verification':($action==='review_report'?'reports':(str_contains($action,'request')?'requests':(str_contains($action,'camp')?'camps':'donors')));
    header('Location: index.php?page=admin&action='.$dest);exit;
  }
  if($action==='donors'){$donors=Donor::all(trim($_GET['q']??''),in_array($_GET['group']??'',BLOOD_GROUPS,true)?$_GET['group']:'');require __DIR__.'/../Views/admin_donors.php';}
  elseif($action==='verification'){$pending=Donor::pending();$vcounts=Donor::verificationCounts();require __DIR__.'/../Views/admin_verification.php';}
  elseif($action==='reports'){$reports=DonorReport::all();require __DIR__.'/../Views/admin_reports.php';}
  elseif($action==='requests'){$requests=BloodRequest::all();require __DIR__.'/../Views/admin_requests.php';}
  elseif($action==='camps'){$camps=BloodCamp::all();require __DIR__.'/../Views/admin_camps.php';}
  elseif($action==='edit_donor'){
    $donor=Donor::find((int)($_GET['id']??0));$errors=[];
    if(!$donor){header('Location: index.php?page=admin&action=donors');exit;}
    require __DIR__.'/../Views/admin_edit_donor.php';
  } else {
    $stats=Donor::stats();$open=BloodRequest::openCount();$byGroup=Donor::byGroup();$byArea=Donor::byArea();
    $byStatus=BloodRequest::byStatus();$units=DonationHistory::totalUnits();$roles=User::countByRole();
    $camps=count(BloodCamp::upcoming());$vcounts=Donor::verificationCounts();$openReports=DonorReport::openCount();
    require __DIR__.'/../Views/admin_dashboard.php';
  }
}
function adminEditDonorPost(): void {
  requireAdmin();$id=(int)($_POST['id']??0);$errors=validateDonor($_POST);
  if($errors){$donor=array_merge(Donor::find($id)??[],$_POST);require __DIR__.'/../Views/admin_edit_donor.php';return;}
  $data=$_POST;$data['is_available']=isset($_POST['is_available'])?1:0;Donor::update($id,$data);
  flash('Donor updated.');header('Location: index.php?page=admin&action=donors');exit;
}
