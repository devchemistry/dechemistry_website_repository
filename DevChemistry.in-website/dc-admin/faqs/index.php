<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

// Toggle Active (POST)
if (is_post()) {
  $action = post("action");

  if ($action === "toggle_active") {
    $id = (int)post("id");
    $val = (int)post("val");

    if ($id > 0 && ($val === 0 || $val === 1)) {
      $stmt = $pdo->prepare("UPDATE faqs SET is_active=? WHERE id=?");
      $stmt->execute([$val, $id]);
    }
    redirect(BASE_URL . "/dc-admin/faqs/");
  }
}

// Fetch FAQs
$stmt = $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id DESC");
$faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$created = get("created");
$updated = get("updated");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage FAQs | <?php echo e(SITE_NAME); ?></title>
  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:1200px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ margin-top:6px; color:#6b7280; font-size:14px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:800; }
    a:hover{ text-decoration:underline; }

    .bar{ margin-top:14px; display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    .btn{
      display:inline-flex; align-items:center; justify-content:center;
      padding:10px 12px; border-radius:12px;
      border:1px solid #e5e7eb; background:#fff;
      font-weight:900; font-size:14px; cursor:pointer;
      text-decoration:none;
    }
    .btn-primary{ background:#2E5367; border-color:#2E5367; color:#fff; }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; }

    .msg{
      margin-top:12px; padding:10px 12px; border-radius:12px;
      font-size:14px; font-weight:800;
      border:1px solid #d1fae5; background:#ecfdf5; color:#065f46;
    }

    .table-wrap{
      margin-top:14px;
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      overflow:hidden;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
    }
    table{ width:100%; border-collapse:collapse; }
    th, td{ padding:12px; border-bottom:1px solid #f1f5f9; text-align:left; vertical-align:top; }
    th{ font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#6b7280; background:#fbfdff; }
    td{ font-size:14px; }

    .badge{
      display:inline-flex; align-items:center;
      padding:6px 10px; border-radius:999px;
      font-weight:900; font-size:12px;
      border:1px solid #e5e7eb;
      background:#fff;
    }
    .on{ color:#047857; border-color:#a7f3d0; background:#ecfdf5; }
    .off{ color:#991b1b; border-color:#fecaca; background:#fff5f5; }

    .actions{ display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .btn-small{
      padding:8px 10px;
      border-radius:10px;
      font-weight:900;
      font-size:13px;
    }

    .q{ font-weight:900; margin-bottom:6px; }
    .a{ color:#6b7280; white-space:pre-wrap; word-break:break-word; }

    @media(max-width:900px){
      th:nth-child(4), td:nth-child(4){ display:none; }
    }
  </style>
</head>
<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Manage FAQs</h1>
        <div class="muted">Add, edit and activate FAQs shown on the public FAQs page.</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/">← Dashboard</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($created): ?>
      <div class="msg">✅ FAQ created successfully.</div>
    <?php endif; ?>
    <?php if ($updated): ?>
      <div class="msg">✅ FAQ updated successfully.</div>
    <?php endif; ?>

    <div class="bar">
      <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/dc-admin/faqs/create.php">+ Add FAQ</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/faqs/" target="_blank">View FAQs Page</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>FAQ</th>
            <th>Category</th>
            <th>Sort</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php if (!$faqs): ?>
            <tr><td colspan="6" style="color:#6b7280;">No FAQs found.</td></tr>
          <?php endif; ?>

          <?php foreach ($faqs as $f): ?>
            <tr>
              <td><strong>#<?php echo (int)$f["id"]; ?></strong></td>

              <td>
                <div class="q"><?php echo e($f["question"]); ?></div>
                <div class="a"><?php echo e($f["answer"]); ?></div>
              </td>

              <td><?php echo e($f["category"] ?? ""); ?></td>

              <td><?php echo (int)($f["sort_order"] ?? 0); ?></td>

              <td>
                <?php if ((int)$f["is_active"] === 1): ?>
                  <span class="badge on">ACTIVE</span>
                <?php else: ?>
                  <span class="badge off">OFF</span>
                <?php endif; ?>
              </td>

              <td>
                <div class="actions">
                  <a class="btn btn-small" href="<?php echo BASE_URL; ?>/dc-admin/faqs/edit.php?id=<?php echo (int)$f["id"]; ?>">Edit</a>

                  <form method="POST" style="margin:0;">
                    <input type="hidden" name="action" value="toggle_active" />
                    <input type="hidden" name="id" value="<?php echo (int)$f["id"]; ?>" />
                    <?php if ((int)$f["is_active"] === 1): ?>
                      <input type="hidden" name="val" value="0" />
                      <button class="btn btn-small" type="submit">Disable</button>
                    <?php else: ?>
                      <input type="hidden" name="val" value="1" />
                      <button class="btn btn-small btn-primary" type="submit">Enable</button>
                    <?php endif; ?>
                  </form>
                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
