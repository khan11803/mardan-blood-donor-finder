<?php
// Database configuration — XAMPP defaults (MySQL, user root, no password).
// For local testing you may set environment variables DB_DSN / DB_USER / DB_PASS.
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn  = getenv('DB_DSN')  ?: 'mysql:host=localhost;dbname=blood_donor;charset=utf8mb4';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
    ]);
    return $pdo;
}

const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
const AREAS = ['Mardan City', 'Sheikh Maltoon', 'Baghdada', 'Par Hoti', 'Toru',
               'Takht Bhai', 'Katlang', 'Rustam', 'Gujrat', 'Charsadda Road', 'Nowshera Road'];

// Which donor groups can give to each patient group (red-cell compatibility).
const COMPATIBLE = [
    'A+'  => ['A+', 'A-', 'O+', 'O-'],
    'A-'  => ['A-', 'O-'],
    'B+'  => ['B+', 'B-', 'O+', 'O-'],
    'B-'  => ['B-', 'O-'],
    'AB+' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
    'AB-' => ['A-', 'B-', 'AB-', 'O-'],
    'O+'  => ['O+', 'O-'],
    'O-'  => ['O-'],
];
