<?php
require_once __DIR__ . '/../config/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$q = trim($_GET['q'] ?? ''); $category = $_GET['category'] ?? ''; $language = $_GET['language'] ?? ''; $era = trim($_GET['era'] ?? '');
$sql = 'SELECT r.id,r.title,r.author,r.category_id,c.name AS category,r.era,r.language,r.views_count,r.thumbnail_path FROM resources r JOIN categories c ON c.id=r.category_id WHERE 1=1'; $params=[];
if ($q !== '') { $sql .= ' AND (r.title LIKE ? OR r.author LIKE ? OR c.name LIKE ? OR r.description LIKE ?)'; $term = '%' . str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], $q) . '%'; array_push($params,$term,$term,$term,$term); }
if ($category !== '') { if (!ctype_digit($category)) { http_response_code(400); echo json_encode(['error'=>'Invalid category']); exit; } $sql .= ' AND r.category_id = ?'; $params[] = (int)$category; }
if ($language !== '') { $sql .= ' AND r.language = ?'; $params[] = $language; }
if ($era !== '') { $sql .= ' AND r.era = ?'; $params[] = $era; }
$sql .= ' ORDER BY r.title'; $stmt=$pdo->prepare($sql); $stmt->execute($params); echo json_encode(['resources'=>$stmt->fetchAll()], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
