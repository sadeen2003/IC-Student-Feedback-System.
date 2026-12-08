<?php
require_once __DIR__.'/includes/functions.php';
if (current_user()) { header('Location: index.php'); exit; }
$pageTitle='Sign In';
require __DIR__.'/includes/header.php';
?>
<div class="loginwrap">
  <div class="loginbrand"><div class="mark">Y</div><h1>YIC Student Feedback</h1><p class="sub">Sign in to submit and track your feedback.</p></div>
  <section class="card">
    <form method="post" action="actions.php">
<?= csrf_field() ?>
      <input type="hidden" name="action" value="login">
      <div><label>Student ID or Email</label><input name="identity" required></div>
      <div><label>Password</label><input type="password" name="password" required></div>
      <button type="submit">Sign In</button>
    </form>
    <p class="hint">No account? <a href="register.php">Register here</a></p>
  </section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
