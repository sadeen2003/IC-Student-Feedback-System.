<?php
require_once __DIR__.'/includes/functions.php';
if (!current_user()) { header('Location: login.php'); exit; }
header('Location: '.(current_user()['role']==='admin'?'admin.php':'dashboard.php'));
exit;
