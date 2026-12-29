<?php
class BloodRequest {
  public static function open(): array {return db()->query("SELECT * FROM blood_requests WHERE status='open' ORDER BY CASE urgency WHEN 'critical' THEN 0 WHEN 'urgent' THEN 1 ELSE 2 END,created_at DESC")->fetchAll();}
  public static function all(): array {return db()->query('SELECT * FROM blood_requests ORDER BY created_at DESC')->fetchAll();}
  public static function find(int $id): ?array {$s=db()->prepare('SELECT * FROM blood_requests WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
  public static function forRequester(int $uid): array {$s=db()->prepare('SELECT * FROM blood_requests WHERE requester_id=? ORDER BY created_at DESC');$s->execute([$uid]);return $s->fetchAll();}
  public static function create(array $d,?int $uid=null): int {
    $s=db()->prepare('INSERT INTO blood_requests(requester_id,patient_name,blood_group,area,hospital,contact_phone,units_needed,urgency,needed_by,note) VALUES(?,?,?,?,?,?,?,?,?,?)');
    $s->execute([$uid,$d['patient_name'],$d['blood_group'],$d['area'],$d['hospital'],$d['contact_phone'],$d['units_needed'],$d['urgency'],$d['needed_by']?:null,$d['note']]);
    return (int)db()->lastInsertId();
  }
  public static function setStatus(int $id,string $st): void {db()->prepare('UPDATE blood_requests SET status=? WHERE id=?')->execute([$st,$id]);}
  public static function delete(int $id): void {db()->prepare('DELETE FROM blood_requests WHERE id=?')->execute([$id]);}
  public static function openCount(): int {return (int)db()->query("SELECT COUNT(*) FROM blood_requests WHERE status='open'")->fetchColumn();}
  public static function byStatus(): array {return db()->query('SELECT status,COUNT(*) c FROM blood_requests GROUP BY status')->fetchAll();}
  public static function matchingOpenForDonor(array $donor): array {
    $groups=[]; foreach(COMPATIBLE as $patient=>$donors){if(in_array($donor['blood_group'],$donors,true))$groups[]=$patient;}
    $in=implode(',',array_fill(0,count($groups),'?'));
    $s=db()->prepare("SELECT * FROM blood_requests WHERE status='open' AND blood_group IN ($in) ORDER BY CASE urgency WHEN 'critical' THEN 0 WHEN 'urgent' THEN 1 ELSE 2 END,created_at DESC");
    $s->execute($groups);return $s->fetchAll();
  }
}
