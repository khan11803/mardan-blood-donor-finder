<?php
class Notification {
  public static function createForDonor(int $donorId,string $title,string $message): void {
    db()->prepare('INSERT INTO notifications(donor_id,request_id,title,message) VALUES(?,NULL,?,?)')
      ->execute([$donorId,$title,(function_exists('mb_substr')?mb_substr($message,0,255):substr($message,0,255))]);
  }
  public static function createForMatches(int $requestId,array $request): int {
    $donors=Donor::matching($request['blood_group'],'',100);$n=0;
    $s=db()->prepare('INSERT INTO notifications(donor_id,request_id,title,message) VALUES(?,?,?,?)');
    foreach($donors as $d){$s->execute([$d['id'],$requestId,'Blood needed: '.$request['blood_group'],$request['patient_name'].' needs '.$request['units_needed'].' unit(s) at '.$request['hospital'].', '.$request['area'].'. Call '.$request['contact_phone']]);$n++;}
    return $n;
  }
  public static function forDonor(int $donorId): array {$s=db()->prepare('SELECT * FROM notifications WHERE donor_id=? ORDER BY created_at DESC LIMIT 30');$s->execute([$donorId]);return $s->fetchAll();}
  public static function unread(int $donorId): int {$s=db()->prepare('SELECT COUNT(*) FROM notifications WHERE donor_id=? AND is_read=0');$s->execute([$donorId]);return (int)$s->fetchColumn();}
  public static function markRead(int $id,int $donorId): void {db()->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND donor_id=?')->execute([$id,$donorId]);}
}
class DonationHistory {
  public static function forDonor(int $id): array {$s=db()->prepare('SELECT * FROM donation_history WHERE donor_id=? ORDER BY donation_date DESC');$s->execute([$id]);return $s->fetchAll();}
  public static function add(int $donorId,string $date,string $hospital,int $units): void {
    db()->prepare('INSERT INTO donation_history(donor_id,donation_date,hospital,units) VALUES(?,?,?,?)')->execute([$donorId,$date,$hospital,$units]);
    db()->prepare('UPDATE donors SET last_donation_date=GREATEST(COALESCE(last_donation_date,?),?) WHERE id=?')->execute([$date,$date,$donorId]);
  }
  public static function totalUnits(): int {return (int)db()->query('SELECT COALESCE(SUM(units),0) FROM donation_history')->fetchColumn();}
}
class BloodCamp {
  public static function upcoming(): array {return db()->query('SELECT * FROM blood_camps WHERE camp_date>=CURDATE() ORDER BY camp_date')->fetchAll();}
  public static function past(): array {return db()->query('SELECT * FROM blood_camps WHERE camp_date<CURDATE() ORDER BY camp_date DESC LIMIT 6')->fetchAll();}
  public static function all(): array {return db()->query('SELECT * FROM blood_camps ORDER BY camp_date DESC')->fetchAll();}
  public static function find(int $id): ?array {$s=db()->prepare('SELECT * FROM blood_camps WHERE id=?');$s->execute([$id]);$r=$s->fetch();return $r?:null;}
  public static function create(array $d): void {
    try{
      db()->prepare('INSERT INTO blood_camps(title,location,area,camp_date,description,organizer,contact_phone) VALUES(?,?,?,?,?,?,?)')
        ->execute([$d['title'],$d['location'],$d['area'],$d['camp_date'],$d['description'],$d['organizer']??'',$d['contact_phone']??'']);
    }catch(PDOException $ex){ // old database without organizer/contact columns
      db()->prepare('INSERT INTO blood_camps(title,location,area,camp_date,description) VALUES(?,?,?,?,?)')
        ->execute([$d['title'],$d['location'],$d['area'],$d['camp_date'],$d['description']]);
    }
  }
  public static function delete(int $id): void {db()->prepare('DELETE FROM blood_camps WHERE id=?')->execute([$id]);}
}

class DonorReport {
  public static function add(int $donorId,string $name,string $reason): int {
    db()->prepare('INSERT INTO donor_reports(donor_id,reporter_name,reason) VALUES(?,?,?)')->execute([$donorId,$name?:'Anonymous',$reason]);
    $s=db()->prepare("SELECT COUNT(*) FROM donor_reports WHERE donor_id=? AND status='open'");$s->execute([$donorId]);$c=(int)$s->fetchColumn();
    if($c>=3) db()->prepare("UPDATE donors SET verification_status='pending',admin_note='Auto-hidden: 3+ reports, admin review needed' WHERE id=?")->execute([$donorId]);
    return $c;
  }
  public static function all(): array { return db()->query('SELECT r.*,d.name donor_name,d.phone,d.verification_status FROM donor_reports r JOIN donors d ON d.id=r.donor_id ORDER BY r.created_at DESC')->fetchAll(); }
  public static function openCount(): int { return (int)db()->query("SELECT COUNT(*) FROM donor_reports WHERE status='open'")->fetchColumn(); }
  public static function markReviewed(int $id): void { db()->prepare("UPDATE donor_reports SET status='reviewed' WHERE id=?")->execute([$id]); }
}
