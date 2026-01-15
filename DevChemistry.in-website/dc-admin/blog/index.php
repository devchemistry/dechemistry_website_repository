<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

// ---------- Filters ----------
$q = trim(get("q", ""));
$status = trim(get("status", "")); // published | draft | ""
$active = get("active", "");       // 1 | 0 | ""

$allowedStatus = ["published", "draft"];
if ($status !== "" && !in_array($status, $allowedStatus, true)) $status = "";
if ($active !== "" && $active !== "1" && $active !== "0") $active = "";

// ---------- Actions (POST) ----------
if (is_post()) {
  $action = post("action");

  // Toggle Active
  if ($action === "toggle_active") {
    $id = (int)post("id");
    $newVal = (int)post("is_active");
    if ($id > 0 && ($newVal === 0 || $newVal === 1)) {
      $stmt = $pdo->prepare("UPDATE blog_posts SET is_active=?, updated_at=NOW() WHERE id=?");
      $stmt->execute([$newVal, $id]);
    }
    redirect(BASE_URL . "/dc-admin/blog/");
  }

  // Update Sort
  if ($action === "update_sort") {
    $id = (int)post("id");
    $sort_order = (int)post("sort_order", 0);
    if ($id > 0) {
      $stmt = $pdo->prepare("UPDATE blog_posts SET sort_order=?, updated_at=NOW() WHERE id=?");
      $stmt->execute([$sort_order, $id]);
    }
    redirect(BASE_URL . "/dc-admin/blog/");
  }
}

// ---------- Build SQL ----------
$sql = "SELECT * FROM blog_posts WHERE 1=1";
$params = [];

if ($q !== "") {
  $sql .= " AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}

if ($status !== "") {
  $sql .= " AND status = ?";
  $params[] = $status;
}

if ($active !== "") {
  $sql .= " AND is_active = ?";
  $params[] = (int)$active;
}

$sql .= " ORDER BY sort_order ASC, id DESC LIMIT 500";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

function badge($text) {
  return '<span class="badge">'.e($text).'</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Blog | <?php echo e(SITE_NAME); ?></title>

  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:1200px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ margin-top:6px; color:#6b7280; font-size:14px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:800; }
    a:hover{ text-decoration:underline; }

    .bar{
      margin-top:14px;
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      align-items:center;
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      padding:12px;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
    }

    input, select{
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      font-weight:700;
      font-size:14px;
      background:#fff;
      outline:none;
    }

    .btn{
      display:inline-flex; align-items:center; justify-content:center;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:900;
      font-size:14px;
      cursor:pointer;
      text-decoration:none;
    }
    .btn-primary{
      background:#2E5367;
      border-color:#2E5367;
      color:#fff;
    }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; }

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
    .small{ font-size:12px; color:#6b7280; }

    .badge{
      display:inline-flex;
      padding:6px 10px;
      border-radius:999px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:900;
      font-size:12px;
      color:#2E5367;
      gap:6px;
    }

    .pill-on{ background:#ecfdf5; border-color:#a7f3d0; color:#047857; }
    .pill-off{ background:#fff5f5; border-color:#fecaca; color:#991b1b; }

    .actions{ display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .btn-mini{
      padding:8px 10px;
      border-radius:10px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:900;
      font-size:13px;
      cursor:pointer;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      justify-content:center;
    }
    .btn-mini:hover{ border-color:#0A7DB2; color:#0A7DB2; }

    .sortbox{
      width:90px;
      padding:8px 10px;
      border-radius:10px;
      border:1px solid #e5e7eb;
      font-weight:900;
      font-size:13px;
    }

    @media(max-width:900px){
      th:nth-child(4), td:nth-child(4){ display:none; } /* hide excerpt column */
    }
  </style>
</head>

<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Manage Blog</h1>
        <div class="muted">Create posts for SEO + trust building (no hype, clean content).</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/">← Dashboard</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <form class="bar" method="GET">
      <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Search title / excerpt / content..." style="min-width:220px; flex:1;" />

      <select name="status">
        <option value="">All Status</option>
        <option value="published" <?php echo ($status==="published")?"selected":""; ?>>Published</option>
        <option value="draft" <?php echo ($status==="draft")?"selected":""; ?>>Draft</option>
      </select>

      <select name="active">
        <option value="">All</option>
        <option value="1" <?php echo ($active==="1")?"selected":""; ?>>Active</option>
        <option value="0" <?php echo ($active==="0")?"selected":""; ?>>Inactive</option>
      </select>

      <button class="btn" type="submit">Apply</button>
      <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/dc-admin/blog/create.php">+ Add Post</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/blog/" target="_blank">View Blog</a>
    </form>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Excerpt</th>
            <th>Status</th>
            <th>Sort</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php if (!$posts): ?>
            <tr><td colspan="8" class="small">No blog posts found.</td></tr>
          <?php endif; ?>

          <?php foreach ($posts as $p): ?>
            <tr>
              <td><strong>#<?php echo (int)$p["id"]; ?></strong></td>

              <td>
                <div><strong><?php echo e($p["title"]); ?></strong></div>
                <div class="small">🕒 <?php echo e($p["created_at"] ?? ""); ?></div>
              </td>

              <td class="small"><?php echo e($p["slug"]); ?></td>

              <td class="small"><?php echo e($p["excerpt"]); ?></td>

              <td><?php echo badge(e($p["status"])); ?></td>

              <td>
                <form method="POST" class="actions">
                  <input type="hidden" name="action" value="update_sort" />
                  <input type="hidden" name="id" value="<?php echo (int)$p["id"]; ?>" />
                  <input class="sortbox" type="number" name="sort_order" value="<?php echo (int)$p["sort_order"]; ?>" />
                  <button class="btn-mini" type="submit">Save</button>
                </form>
              </td>

              <td>
                <?php if ((int)$p["is_active"] === 1): ?>
                  <span class="badge pill-on">ACTIVE</span>
                <?php else: ?>
                  <span class="badge pill-off">INACTIVE</span>
                <?php endif; ?>
              </td>

              <td>
                <div class="actions">
                  <a class="btn-mini" href="<?php echo BASE_URL; ?>/dc-admin/blog/edit.php?id=<?php echo (int)$p["id"]; ?>">Edit</a>

                  <form method="POST">
                    <input type="hidden" name="action" value="toggle_active" />
                    <input type="hidden" name="id" value="<?php echo (int)$p["id"]; ?>" />
                    <input type="hidden" name="is_active" value="<?php echo ((int)$p["is_active"] === 1) ? 0 : 1; ?>" />
                    <button class="btn-mini" type="submit">
                      <?php echo ((int)$p["is_active"] === 1) ? "Deactivate" : "Activate"; ?>
                    </button>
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
