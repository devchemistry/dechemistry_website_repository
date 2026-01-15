<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/helpers.php";

require_admin();

$pdo = db();

$enqCount = (int)$pdo->query("SELECT COUNT(*) FROM enquiries")->fetchColumn();
$newCount = (int)$pdo->query("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn();
$resCount = (int)$pdo->query("SELECT COUNT(*) FROM resources")->fetchColumn();
$faqCount = (int)$pdo->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
$blogCount = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard | <?php echo e(SITE_NAME); ?></title>
  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:1100px; margin:0 auto; padding:30px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:700; }
    .grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-top:16px; }
    .card{ background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:16px; box-shadow:0 10px 25px rgba(0,0,0,0.05); }
    .num{ font-size:26px; font-weight:900; color:#2E5367; }
    .label{ color:#6b7280; margin-top:4px; }
    .links{ margin-top:16px; display:flex; gap:12px; flex-wrap:wrap; }
    .btn{ background:#2E5367; color:#fff; padding:10px 12px; border-radius:10px; font-weight:800; }
    .btn:hover{ background:#0A7DB2; }
    @media(max-width:900px){ .grid{ grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <main class="wrap">
    <div class="top">
      <h1>Admin Dashboard</h1>
      <div>
        <a href="<?php echo BASE_URL; ?>/">View Website</a> |
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>

      </div>
    </div>

    <div class="grid">
      <div class="card"><div class="num"><?php echo $enqCount; ?></div><div class="label">Total Enquiries</div></div>
      <div class="card"><div class="num"><?php echo $newCount; ?></div><div class="label">New Enquiries</div></div>
      <div class="card"><div class="num"><?php echo $resCount; ?></div><div class="label">Resources</div></div>
      <div class="card"><div class="num"><?php echo $faqCount; ?></div><div class="label">FAQs</div></div>
      <div class="card"><div class="num"><?php echo $blogCount; ?></div><div class="label">Blog Posts</div></div>
    </div>

    <div class="links">
      <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/enquiries/">Manage Enquiries</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/resources/">Manage Resources</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/faqs/">Manage FAQs</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/blog/">Manage Blog</a>
    </div>
  </main>
</body>
</html>
