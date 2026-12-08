<?php
require_once __DIR__.'/includes/functions.php';
if (current_user()) { header('Location: index.php'); exit; }
$pageTitle='Create Student Account';
require __DIR__.'/includes/header.php';
?>
<div class="loginwrap">
  <div class="loginbrand"><h1>Create student account</h1><p class="sub">Register to submit and track your feedback.</p></div>
  <section class="card">
    <form method="post" action="actions.php">
<?= csrf_field() ?>
      <input type="hidden" name="action" value="register">
      <div><label>Full Name</label><input name="name" required minlength="3"></div>
      <div><label>Student ID</label><input name="id" required></div>
      <div><label>Email</label><input type="email" name="email" required></div>
      <div><label>Password</label><input type="password" name="password" required minlength="8"></div>
      <button type="submit">Create Account</button>
    </form>
    <p class="hint">Already registered? <a href="login.php">Sign in</a></p>
  </section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
