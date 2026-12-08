<?php
// CLI only: php scripts/promote_admin.php student@example.com
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if ($argc !== 2 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL)) { fwrite(STDERR, "Usage: php scripts/promote_admin.php student@example.com\n"); exit(1); }
require_once __DIR__ . '/../config/db.php';
$stmt=$pdo->prepare('UPDATE users SET role=? WHERE email=?'); $stmt->execute(['admin',strtolower(trim($argv[1]))]);
if ($stmt->rowCount()) echo "Account promoted to admin.\n"; else { $check=$pdo->prepare('SELECT role FROM users WHERE email=?'); $check->execute([strtolower(trim($argv[1]))]); $role=$check->fetchColumn(); if ($role==='admin') echo "Account is already an admin.\n"; else { fwrite(STDERR,"Account not found. Register first.\n"); exit(1); } }
