<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

$error = "";
$success = "";

// -------------------- ACTIONS (POST) --------------------
if (is_post()) {
  $action = post("action");

  // ADD CATEGORY
  if ($action === "add_category") {
    $name = trim(post("name"));
    $sort_order = (int) post("sort_order", 0);
    $is_active = post("is_active") === "1" ? 1 : 0;

    if ($name === "") {
      $error = "Category name is required.";
    } else {
      $stmt = $pdo->prepare("INSERT INTO resource_categories (name, sort_order, is_active, created_at) VALUES (?, ?, ?, NOW())");
      $stmt->execute([$name, $sort_order, $is_active]);
      redirect(BASE_URL . "/dc-admin/resources/categories.php?ok=1");
    }
  }

  // UPDATE CATEGORY
  if ($action === "update_category") {
    $id = (int) post("id");
    $name = trim(post("name"));
    $sort_order = (int) post("sort_order", 0);
    $is_active = post("is_active") === "1" ? 1 : 0;

    if ($id <= 0) {
      $error = "Invalid category ID.";
    } elseif ($name === "") {
      $error = "Category name is required.";
    } else {
      $stmt = $pdo->prepare("UPDATE resource_categories SET name=?, sort_order=?, is_active=? WHERE id=?");
      $stmt->execute([$name, $sort_order, $is_active, $id]);
      redirect(BASE_URL . "/dc-admin/resources/categories.php?updated=1");
    }
  }
}

// -------------------- SUCCESS FLAGS --------------------
if (get("ok") === "1") $success = "Category added successfully.";
if (get("updated") === "1") $success = "Category updated successfully.";

// -------------------- FETCH CATEGORIES --------------------
$stmt = $pdo->query("SELECT * FROM resource_categories ORDER BY sort_order ASC, id ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Resource Categories | <?php echo e(SITE_NAME); ?></title>

  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:1100px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ color:#6b7280; font-size:14px; margin-top:6px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:800; }
    a:hover{ text-decoration:underline; }

    .grid{
      margin-top:16px;
      display:grid;
      grid-template-columns: 1fr 1.2fr;
      gap:14px;
      align-items:start;
    }

    .card{
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      padding:16px;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
      min-width:0;
    }

    .msg{
      margin-top:10px;
      padding:10px 12px;
      border-radius:12px;
      font-size:14px;
      font-weight:700;
    }
    .msg.ok{ background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; }
    .msg.err{ background:#fff5f5; border:1px solid #fecaca; color:#991b1b; }

    label{ display:block; font-weight:900; font-size:13px; margin:12px 0 6px; }
    input, select{
      width:100%;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      font-size:14px;
      background:#fff;
    }

    .row{ display:grid; grid-template-columns: 1fr 1fr; gap:10px; }
    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:900;
      cursor:pointer;
      text-decoration:none;
      font-size:14px;
    }
    .btn-primary{
      background:#2E5367;
      border-color:#2E5367;
      color:#fff;
    }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; }

    table{ width:100%; border-collapse:collapse; }
    th, td{ padding:10px 10px; border-bottom:1px solid #f1f5f9; text-align:left; vertical-align:top; }
    th{ font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#6b7280; background:#fbfdff; }
    td{ font-size:14px; }
    .small{ font-size:12px; color:#6b7280; }

    .badge{
      display:inline-block;
      padding:6px 10px;
      border-radius:999px;
      font-weight:900;
      font-size:12px;
      border:1px solid #e5e7eb;
      background:#fff;
    }
    .on{ color:#047857; border-color:#a7f3d0; background:#ecfdf5; }
    .off{ color:#991b1b; border-color:#fecaca; background:#fff5f5; }

    .inline-form{
      display:grid;
      grid-template-columns: 1.4fr 0.6fr 0.6fr 0.6fr;
      gap:8px;
      align-items:center;
    }

    @media(max-width:900px){
      .grid{ grid-template-columns:1fr; }
      .inline-form{ grid-template-columns:1fr; }
    }
  </style>
</head>

<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Resource Categories</h1>
        <div class="muted">These categories will appear as tabs on the Resources page.</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/resources/">← Back to Resources</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($success): ?>
      <div class="msg ok"><?php echo e($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="msg err"><?php echo e($error); ?></div>
    <?php endif; ?>

    <div class="grid">

      <!-- ADD CATEGORY -->
      <section class="card">
        <h2 style="margin:0 0 8px; font-size:16px;">Add New Category</h2>
        <div class="small">Example: Physics, Chemistry, Maths, Biology, Boards, Strategy</div>

        <form method="POST" style="margin-top:12px;">
          <input type="hidden" name="action" value="add_category" />

          <label for="name">Category Name</label>
          <input id="name" name="name" type="text" placeholder="Enter category name" required />

          <div class="row">
            <div>
              <label for="sort_order">Sort Order</label>
              <input id="sort_order" name="sort_order" type="number" value="0" />
            </div>

            <div>
              <label for="is_active">Status</label>
              <select id="is_active" name="is_active">
                <option value="1" selected>Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
          </div>

          <button class="btn btn-primary" type="submit" style="margin-top:12px; width:100%;">
            Add Category
          </button>
        </form>
      </section>

      <!-- LIST + EDIT -->
      <section class="card">
        <h2 style="margin:0 0 8px; font-size:16px;">All Categories</h2>
        <div class="small">You can edit name, order, and active status here.</div>

        <div style="margin-top:12px; overflow:auto;">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Sort</th>
                <th>Status</th>
                <th>Update</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$categories): ?>
                <tr><td colspan="5" class="small">No categories yet.</td></tr>
              <?php endif; ?>

              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td><strong>#<?php echo (int)$cat["id"]; ?></strong></td>

                  <td colspan="4">
                    <form method="POST" class="inline-form">
                      <input type="hidden" name="action" value="update_category" />
                      <input type="hidden" name="id" value="<?php echo (int)$cat["id"]; ?>" />

                      <input name="name" type="text" value="<?php echo e($cat["name"]); ?>" required />

                      <input name="sort_order" type="number" value="<?php echo (int)$cat["sort_order"]; ?>" />

                      <select name="is_active">
                        <option value="1" <?php echo ((int)$cat["is_active"] === 1) ? "selected" : ""; ?>>Active</option>
                        <option value="0" <?php echo ((int)$cat["is_active"] === 0) ? "selected" : ""; ?>>Inactive</option>
                      </select>

                      <button class="btn btn-primary" type="submit">Save</button>
                    </form>

                    <div style="margin-top:8px;">
                      <span class="badge <?php echo ((int)$cat["is_active"] === 1) ? "on" : "off"; ?>">
                        <?php echo ((int)$cat["is_active"] === 1) ? "ACTIVE" : "INACTIVE"; ?>
                      </span>
                      <span class="small">Created: <?php echo e($cat["created_at"] ?? ""); ?></span>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

    </div>
  </main>
</body>
</html>
