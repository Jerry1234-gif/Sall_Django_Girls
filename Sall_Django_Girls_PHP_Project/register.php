<?php
session_start(); require_once __DIR__ . '/includes/config.php';
if (!empty($_SESSION['user_id'])) redirect_to('dashboard.php');
$pageTitle = 'Sign Up'; $errors = []; $name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['full_name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? ''; $confirm = $_POST['confirm_password'] ?? '';
  if (!verify_csrf()) $errors[] = 'Your session expired. Please try again.';
  if (mb_strlen($name) < 2) $errors[] = 'Enter your full name.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
  if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
  if ($password !== $confirm) $errors[] = 'The passwords do not match.';
  if (!$errors) {
    try {
      $q = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1'); $q->execute([$email]);
      if ($q->fetch()) $errors[] = 'This email is already registered. Please log in.';
      else {
        $q = db()->prepare('INSERT INTO users (full_name,email,password_hash) VALUES (?,?,?)');
        $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        $_SESSION['flash'] = 'Your account is ready. Please log in.'; redirect_to('login.php');
      }
    } catch (PDOException $ex) { $errors[] = 'Could not create the account. Check the database setup.'; }
  }
}
require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-shell shell"><section class="auth-story"><span class="eyebrow">YOUR NEXT CHAPTER</span><h1>Make space for <span>your potential.</span></h1><p>Create your account and begin exploring technology with Django Girls.</p><div class="auth-stamp">Curious minds<br><strong>build futures.</strong></div></section><section class="form-card"><div class="form-heading"><div class="form-icon">✦</div><h2>Create an account</h2><p>Start your Django Girls journey.</p></div><?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label for="full_name">Full name</label><input id="full_name" name="full_name" value="<?= e($name) ?>" autocomplete="name" required><label for="email">Email address</label><input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required><label for="password">Password <small>(minimum 8 characters)</small></label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required><button class="btn btn-primary btn-full" type="submit">Create account <span>→</span></button></form><p class="form-bottom">Already registered? <a href="login.php">Log in</a></p></section></main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
