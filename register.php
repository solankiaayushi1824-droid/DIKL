<?php
require_once __DIR__ . '/config/bootstrap.php';
if (logged_in()) redirect('dashboard.php');
$error = ''; $name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) $error = 'Enter a valid name and email address.';
    elseif (strlen($password) < 8 || strlen($password) > 72) $error = 'Password must be between 8 and 72 bytes.';
    elseif ($password !== ($_POST['confirm_password'] ?? '')) $error = 'Passwords do not match.';
    else { try { $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)'); $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); flash('Account created. Please log in.'); redirect('login.php'); } catch (PDOException $ex) { if ($ex->getCode() === '23000') $error = 'An account with this email already exists.'; else throw $ex; } }
}
header_page('Create account'); ?><section class="shell auth-wrap"><div class="auth-card"><span class="eyebrow">YOUR LEARNING JOURNEY</span><h1>Join the library.</h1><p>Save resources, take notes, and make knowledge your own.</p><?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?><form method="post" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><label>Full name<input name="name" required maxlength="150" value="<?= e($name) ?>" autocomplete="name"></label><label>Email address<input name="email" type="email" required maxlength="255" value="<?= e($email) ?>" autocomplete="email"></label><label>Password<input name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label><label>Confirm password<input name="confirm_password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label><button class="button">Create account <span>→</span></button></form><p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p></div></section><?php footer_page();
