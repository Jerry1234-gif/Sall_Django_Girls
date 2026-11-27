<?php
session_start(); require_once __DIR__ . '/includes/config.php';
if (!empty($_SESSION['user_id'])) redirect_to('dashboard.php');
$pageTitle='Login'; $error=''; $email=''; $flash=$_SESSION['flash']??''; unset($_SESSION['flash']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
  if (!verify_csrf()) $error='Your session expired. Refresh and try again.';
  elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='') $error='Enter a valid email address and password.';
  else {
    try {
      $q=db()->prepare('SELECT id,full_name,email,password_hash FROM users WHERE email=? LIMIT 1'); $q->execute([$email]); $user=$q->fetch();
      if ($user && password_verify($password,$user['password_hash'])) {
        session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; $_SESSION['user_name']=$user['full_name']; $_SESSION['user_email']=$user['email']; redirect_to('dashboard.php');
      }
      $error='The email or password is incorrect.';
    } catch (PDOException $ex) { $error='Login is unavailable. Check the database setup.'; }
  }
}
require_once __DIR__ . '/includes/header.php';
?>
<main class="auth-shell shell"><section class="auth-story"><span class="eyebrow">WELCOME BACK</span><h1>Keep learning.<br><span>Keep becoming.</span></h1><p>Log in to return to your personal learning space.</p><div class="auth-stamp">Your journey.<br><strong>Your pace.</strong></div></section><section class="form-card"><div class="form-heading"><div class="form-icon">♡</div><h2>Welcome back</h2><p>Enter your details to continue.</p></div><?php if ($flash): ?><div class="alert success"><?= e($flash) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label for="email">Email address</label><input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-primary btn-full" type="submit">Log in <span>→</span></button></form><p class="form-bottom">New to Django Girls? <a href="register.php">Create an account</a></p></section></main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
