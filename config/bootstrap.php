<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
require_once __DIR__ . '/db.php';
function db_query(PDO $pdo, string $sql): PDOStatement { $stmt = $pdo->prepare($sql); $stmt->execute(); return $stmt; }
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid request token. Refresh and try again.'); } }
function logged_in(): bool { return isset($_SESSION['user_id']); }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function require_admin(): void { if (!logged_in() || ($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Administrator access required.'); } }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function redirect(string $location): void { header('Location: ' . $location); exit; }
function header_page(string $title, string $base = ''): void {
    $flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?> | DIKL</title><link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css"><script defer src="<?= e($base) ?>assets/js/app.js"></script></head><body><header class="site-header"><div class="shell nav"><a class="brand" href="<?= e($base) ?>index.php"><span class="brand-mark">✳</span><span>DIKL<small>Digital Indian Knowledge Library</small></span></a><nav aria-label="Main navigation"><a href="<?= e($base) ?>explore.php">Explore</a><?php if (logged_in()): ?><a href="<?= e($base) ?>dashboard.php">My library</a><?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a href="<?= e($base) ?>admin/index.php">Admin</a><?php endif; ?><form method="post" action="<?= e($base) ?>logout.php" class="inline"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="nav-button">Log out</button></form><?php else: ?><a href="<?= e($base) ?>login.php">Log in</a><a class="nav-cta" href="<?= e($base) ?>register.php">Create account</a><?php endif; ?></nav></div></header><?php if ($flash): ?><div class="shell notice" role="status"><?= e($flash) ?></div><?php endif; ?><main><?php
}
function footer_page(): void { ?></main><footer><div class="shell footer-inner"><span>✳ &nbsp; DIKL</span><span>Preserving knowledge. Inspiring discovery.</span><span>An academic project on Indian Knowledge Systems</span></div></footer></body></html><?php }
function resource_card(array $r, string $base = ''): void { ?><article class="card"><a class="cover cover-<?= (int)$r['category_id'] % 5 ?>" href="<?= e($base) ?>reader.php?id=<?= (int)$r['id'] ?>"><?php if (!empty($r['thumbnail_path'])): ?><img src="<?= e($base . $r['thumbnail_path']) ?>" alt=""><?php else: ?><span class="cover-glyph">✺</span><span class="cover-title"><?= e($r['title']) ?></span><?php endif; ?><span class="cover-label"><?= e($r['language']) ?></span></a><div class="card-body"><span class="eyebrow"><?= e($r['category']) ?></span><h3><a href="<?= e($base) ?>reader.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></h3><p><?= e($r['author']) ?></p><div class="card-meta"><span><?= e($r['era']) ?></span><span><?= number_format((int)$r['views_count']) ?> views</span></div></div></article><?php }
