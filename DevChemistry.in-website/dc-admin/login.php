<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/helpers.php";
require_once __DIR__ . "/../includes/auth.php";

if (admin_logged_in()) {
  redirect(BASE_URL . "/dc-admin/");
}

$error = "";

if (is_post()) {
  $username = post("username");
  $password = post("password");

  if (admin_login($username, $password)) {
    redirect(BASE_URL . "/dc-admin/");
  } else {
    $error = "Invalid login details.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | <?php echo e(SITE_NAME); ?></title>
  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:520px; margin:0 auto; padding:60px 16px; }
    .card{ background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:20px; box-shadow:0 10px 25px rgba(0,0,0,0.06); }
    h1{ margin:0 0 10px; font-size:22px; }
    p{ margin:0 0 14px; color:#6b7280; font-size:14px; }
    label{ display:block; font-weight:700; margin:12px 0 6px; font-size:14px; }
    input{ width:100%; padding:12px; border-radius:10px; border:1px solid #e5e7eb; font-size:14px; }
    button{ margin-top:14px; width:100%; padding:12px; border:none; border-radius:10px; background:#2E5367; color:#fff; font-weight:800; cursor:pointer; }
    button:hover{ background:#0A7DB2; }
    .error{ background:#fff5f5; border:1px solid #fecaca; color:#991b1b; padding:10px; border-radius:10px; margin-top:10px; font-size:14px; }
  </style>
</head>
<body>
  <main class="wrap">
    <div class="card">
      <h1>Admin Login</h1>
      <p>DEV CHEMISTRY internal admin panel.</p>

      <?php if ($error): ?>
        <div class="error"><?php echo e($error); ?></div>
      <?php endif; ?>

      <form method="POST">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required />

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required />

        <button type="submit">Login</button>
      </form>
    </div>
  </main>
</body>
</html>
