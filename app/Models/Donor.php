<?php
class Donor {
  private static function eligibleSql(): string { return "(last_donation_date IS NULL OR last_donation_date <= DATE_SUB(CURDATE(), INTERVAL 90 DAY))"; }
  public static function search(string $group,string $area,bool $compatible,int $page=1,string $sort='exact',int $perPage=12): array {
    $groups=$compatible&&isset(COMPATIBLE[$group])?COMPATIBLE[$group]:[$group];
    $in=implode(',',array_fill(0,count($groups),'?'));
    $where="blood_group IN ($in) AND is_available=1 AND verification_status='verified' AND ".self::eligibleSql();
    $params=$groups;
    if($area!==''){$where.=' AND area=?';$params[]=$area;}
    $cs=db()->prepare("SELECT COUNT(*) FROM donors WHERE $where");$cs->execute($params);$total=(int)$cs->fetchColumn();
    $order=match($sort){'age'=>'age ASC','name'=>'name ASC','rested'=>'last_donation_date ASC',default=>'(blood_group=?) DESC,last_donation_date ASC'};
    $sql="SELECT * FROM donors WHERE $where ORDER BY $order LIMIT ? OFFSET ?";
    $p=$params; if($sort==='exact')$p[]=$group; $p[]=$perPage;$p[]=max(0,($page-1)*$perPage);
    $s=db()->prepare($sql);$s->execute($p);
    return ['rows'=>$s->fetchAll(),'total'=>$total,'pages'=>max(1,(int)ceil($total/$perPage))];
  }
  public static function matching(string $group,string $area='',int $limit=20): array {
    $r=self::search($group,$area,true,1,'exact',$limit); return $r['rows'];
  }
  public static function all(string $q='',string $group=''): array {
    $sql='SELECT * FROM donors WHERE 1=1';$p=[];
    if($q!==''){$sql.=' AND (name LIKE ? OR phone LIKE ? OR area LIKE ?)';$p=array_merge($p,["%$q%","%$q%","%$q%"]);}
    if($group!==''){$sql.=' AND blood_group=?';$p[]=$group;}
    $sql.=' ORDER BY name';$s=db()->prepare($sql);$s->execute($p);return $s->fetchAll();
  }
  public static function find(int $id): ?array {$s=db()->prepare('SELECT * FROM donors WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
  public static function findByUser(int $uid): ?array {$s=db()->prepare('SELECT * FROM donors WHERE user_id=?');$s->execute([$uid]);return $s->fetch()?:null;}
  public static function phoneExists(string $phone,?int $exceptId=null): bool {
    $sql="SELECT COUNT(*) FROM donors WHERE REPLACE(REPLACE(phone,'-',''),' ','')=?";$p=[$phone];
    if($exceptId){$sql.=' AND id<>?';$p[]=$exceptId;}
    $s=db()->prepare($sql);$s->execute($p);return (int)$s->fetchColumn()>0;
  }
  public static function emailExists(string $email): bool { if($email==='')return false; $s=db()->prepare('SELECT COUNT(*) FROM donors WHERE LOWER(email)=LOWER(?)');$s->execute([$email]);return (int)$s->fetchColumn()>0; }
  public static function documentHashExists(string $h): bool { if($h==='')return false; $s=db()->prepare('SELECT COUNT(*) FROM donors WHERE document_hash=? OR selfie_hash=?');$s->execute([$h,$h]);return (int)$s->fetchColumn()>0; }
  public static function allImageAhashes(): array {
    try{$rows=db()->query('SELECT document_ahash,selfie_ahash FROM donors')->fetchAll();}
    catch(Throwable $e){return [];} // purana database (columns nahi) - exact hash check phir bhi chalta hai
    $out=[];foreach($rows as $r)$out[]=['doc'=>$r['document_ahash']?:null,'selfie'=>$r['selfie_ahash']?:null];
    return $out;
  }
  public static function pending(): array { return db()->query("SELECT * FROM donors WHERE verification_status='pending' ORDER BY created_at DESC,id DESC")->fetchAll(); }
  public static function setVerification(int $id,string $status,string $note=''): void { db()->prepare('UPDATE donors SET verification_status=?,admin_note=? WHERE id=?')->execute([$status,$note?:null,$id]); }
  public static function verificationCounts(): array { $o=['pending'=>0,'verified'=>0,'rejected'=>0]; foreach(db()->query('SELECT verification_status,COUNT(*) c FROM donors GROUP BY verification_status') as $r)$o[$r['verification_status']]=(int)$r['c']; return $o; }
  public static function create(array $d,?int $uid=null): int {
    $status=in_array($d['verification_status']??'pending',['pending','verified','rejected'],true)?$d['verification_status']:'pending';
    $vals=[$uid,$d['name'],$d['blood_group'],$d['area'],$d['phone'],$d['age'],$d['gender'],$d['last_donation_date']?:null,isset($d['is_available'])?(int)$d['is_available']:1,$status,($d['email']??'')?:null,($d['cnic_last4']??'')?:null,($d['id_note']??'')?:null,($d['document_path']??'')?:null,($d['document_hash']??'')?:null,($d['selfie_path']??'')?:null,($d['selfie_hash']??'')?:null,isset($d['face_detected'])?(int)$d['face_detected']:null,(int)($d['auto_score']??0),($d['verification_reason']??'')?:null];
    try{
      $s=db()->prepare('INSERT INTO donors(user_id,name,blood_group,area,phone,age,gender,last_donation_date,is_available,verification_status,email,cnic_last4,id_note,document_path,document_hash,selfie_path,selfie_hash,face_detected,auto_score,verification_reason,document_ahash,selfie_ahash) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
      $s->execute(array_merge($vals,[($d['document_ahash']??'')?:null,($d['selfie_ahash']??'')?:null]));
    }catch(PDOException $e){ // purana database bina ahash columns ke
      if(!str_contains($e->getMessage(),'ahash'))throw $e;
      $s=db()->prepare('INSERT INTO donors(user_id,name,blood_group,area,phone,age,gender,last_donation_date,is_available,verification_status,email,cnic_last4,id_note,document_path,document_hash,selfie_path,selfie_hash,face_detected,auto_score,verification_reason) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
      $s->execute($vals);
    }
    return (int)db()->lastInsertId();
  }
  public static function update(int $id,array $d): void {
    $s=db()->prepare('UPDATE donors SET name=?,blood_group=?,area=?,phone=?,age=?,gender=?,last_donation_date=?,is_available=? WHERE id=?');
    $s->execute([$d['name'],$d['blood_group'],$d['area'],$d['phone'],$d['age'],$d['gender'],$d['last_donation_date']?:null,isset($d['is_available'])?(int)$d['is_available']:1,$id]);
  }
  public static function delete(int $id): void {db()->prepare('DELETE FROM donors WHERE id=?')->execute([$id]);}
  public static function stats(): array {
    $row=db()->query("SELECT COUNT(*) total,SUM(CASE WHEN is_available=1 AND verification_status='verified' AND ".self::eligibleSql()." THEN 1 ELSE 0 END) available,SUM(verification_status='verified') verified,SUM(verification_status='pending') pending FROM donors")->fetch();
    return ['total'=>(int)$row['total'],'available'=>(int)($row['available']??0),'verified'=>(int)($row['verified']??0),'pending'=>(int)($row['pending']??0)];
  }
  public static function byGroup(): array {return db()->query('SELECT blood_group,COUNT(*) c FROM donors GROUP BY blood_group ORDER BY FIELD(blood_group,"O+","A+","B+","AB+","O-","A-","B-","AB-")')->fetchAll();}
  public static function byArea(): array {return db()->query('SELECT area,COUNT(*) c FROM donors GROUP BY area ORDER BY c DESC')->fetchAll();}
  public static function isEligible(array $d): bool {return ($d['verification_status']??'verified')==='verified'&&!empty($d['is_available'])&&(empty($d['last_donation_date'])||strtotime($d['last_donation_date'])<=strtotime('-90 days'));}
}
