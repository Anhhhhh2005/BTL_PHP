<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Nếu đã đăng nhập thì đưa về trang chủ ứng dụng (đổi đường dẫn theo dự án của bạn)
if (!empty($_SESSION['user_id'])) {
  header('Location: view/index.php');
  exit;
}

// Đọc thông báo lỗi (nếu có) do login_process.php chuyển về
$err = $_GET['e'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập - BTL PHP</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#f6f7fb;--card:#fff;--text:#1f2937;--muted:#6b7280;--primary:#2563eb;--border:#e5e7eb;}
    *{box-sizing:border-box} body{margin:0;background:var(--bg);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;color:var(--text)}
    .wrap{min-height:100vh;display:grid;place-items:center;padding:28px}
    .card{width:100%;max-width:420px;background:var(--card);border:1px solid var(--border);border-radius:16px;
          box-shadow:0 10px 30px rgba(0,0,0,.06);padding:28px}
    h1{margin:0 0 6px;font-size:22px}
    p.muted{margin:0 0 18px;color:var(--muted);font-size:14px}
    label{display:block;margin:12px 0 6px;font-size:13px}
    input{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:10px;font-size:15px;outline:none}
    input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
    .btn{width:100%;padding:12px 14px;border:none;border-radius:10px;background:var(--primary);color:#fff;font-weight:600;cursor:pointer;margin-top:14px}
    .btn:hover{background:#1e4fd9}
    .error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;padding:10px 12px;border-radius:8px;margin-bottom:12px;font-size:14px}
    .hint{margin-top:12px;font-size:13px;color:var(--muted);text-align:center}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Đăng nhập</h1>
      <p class="muted">BTL PHP — Ứng dụng quản lý</p>

      <?php if ($err): ?>
        <div class="error">
          <?= $err === 'empty' ? 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.'
               : ($err === 'invalid' ? 'Sai tên đăng nhập hoặc mật khẩu.'
               : 'Đăng nhập thất bại, thử lại.') ?>
        </div>
      <?php endif; ?>

      <!-- Chú ý: index.php ở GỐC dự án => dùng đường dẫn tương đối tới handle/ -->
      <form method="POST" action="./handle/login_process" novalidate>
        <label for="username">Tên đăng nhập</label>
        <input id="username" name="username" autocomplete="username" required>

        <label for="password">Mật khẩu</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>

        <button class="btn" type="submit">Đăng nhập</button>
      </form>

      <div class="hint">Mẹo: tạo sẵn tài khoản mẫu <strong>admin / admin123</strong> để thử.</div>
    </div>
  </div>
</body>
</html>
