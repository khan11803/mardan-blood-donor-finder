<?php
class User {
  public static function findByUsername(string $u): ?array { $s=db()->prepare('SELECT * FROM users WHERE username=?'); $s->execute([$u]); return $s->fetch()?:null; }
  public static function create(string $u,string $p,string $role): int { $s=db()->prepare('INSERT INTO users(username,password_hash,role) VALUES(?,?,?)'); $s->execute([$u,password_hash($p,PASSWORD_DEFAULT),$role]); return (int)db()->lastInsertId(); }
  public static function checkPassword(array $user,string $p): bool { return password_verify($p,$user['password_hash']); }
  public static function countByRole(): array { return db()->query('SELECT role,COUNT(*) c FROM users GROUP BY role')->fetchAll(); }
}
