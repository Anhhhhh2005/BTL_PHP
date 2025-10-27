<?php
require_once __DIR__ . '/../function/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = (string)($_POST['password'] ?? '');
  if ($u === '' || $p === '') {
    header('Location: /BTL_PHP/index.php?e=empty'); exit;
  }
  if (auth_login($u, $p)) {
    header('Location: /BTL_PHP/view/index.php'); // trang nội bộ sau đăng nhập
  } else {
    header('Location: /BTL_PHP/index.php?e=invalid');
  }
  exit;
}
