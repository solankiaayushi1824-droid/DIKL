<?php
require_once __DIR__ . '/../config/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (!logged_in()) { http_response_code(401); echo json_encode(['error'=>'Please log in first.']); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); echo json_encode(['error'=>'Invalid request token. Refresh and try again.']); exit; }
$id=filter_input(INPUT_POST,'resource_id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if (!$id) { http_response_code(400); echo json_encode(['error'=>'Invalid resource.']); exit; }
$stmt=$pdo->prepare('SELECT id FROM resources WHERE id=?'); $stmt->execute([$id]); if (!$stmt->fetch()) { http_response_code(404); echo json_encode(['error'=>'Resource not found.']); exit; }
$stmt=$pdo->prepare('DELETE FROM bookmarks WHERE user_id=? AND resource_id=?'); $stmt->execute([$_SESSION['user_id'],$id]); if ($stmt->rowCount()) $bookmarked=false; else { $stmt=$pdo->prepare('INSERT IGNORE INTO bookmarks (user_id,resource_id) VALUES (?,?)'); $stmt->execute([$_SESSION['user_id'],$id]); $bookmarked=true; } echo json_encode(['bookmarked'=>$bookmarked]);
