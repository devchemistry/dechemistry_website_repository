<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

$id = (int)get("id", 0);
if ($id <= 0) redirect(BASE_URL . "/dc-admin/blog/");

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) redirect(BASE_URL . "/dc-admin/blog/");

$error = "";

function make_slug($text) {
  $text = strtolower(trim($text));
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/[\s-]+/', '-', $text);
  return trim($text, '-');
}

if (is_post()) {
  $title = trim(post("title"));
  $slug = trim(post("slug"));
  $excerpt = trim(post("excerpt"));
  $content = trim(post("content"));
  $featured_image = trim(post("featured_image"));
  $status = trim(post("status", "draft"));
  $sort_order = (int)post("sort_order", 0);
  $is_active = post("is_active") === "1" ? 1 : 0;

  if ($title === "") {
    $error = "Title is required.";
  }

  if (!$error) {
    if ($slug === "") $slug = make_slug($title);

    // Ensure unique slug (except itself)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE slug=? AND id<>?");
    $stmt->execute([$slug, $id]);
    $exists = (int)$stmt->fetchColumn();
    if ($exists > 0) {
      $slug .= "-" . date("YmdHis");
    }

    $stmt = $pdo->prepare("
      UPDATE blog_posts SET
        title=?,
        slug=?,
        excerpt=?,
        content=?,
        featured_image=?,
        status=?,
        sort_order=?,
        is_active=?,
        updated_at=NOW()
      WHERE id=?
      LIMIT 1
    ");

    $stmt->execute([
      $title,
      $slug,
      $excerpt,
      $content,
      $featured_image,
      $status,
      $sort_order,
      $is_active,
      $id
    ]);

    redirect(BASE_URL . "/dc-admin/blog/?updated=1");
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Blog Post | <?php echo e(SITE_NAME); ?></title>

  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:980px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ color:#6b7280; font-size:14px; margin-top:6px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:800; }
    a:hover{ text-decoration:underline; }

    .card{
      margin-top:14px;
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      padding:16px;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
    }

    .msg{
      margin-top:12px;
      padding:10px 12px;
      border-radius:12px;
      font-size:14px;
      font-weight:700;
    }
    .msg.err{ background:#fff5f5; border:1px solid #fecaca; color:#991b1b; }

    label{ display:block; font-weight:900; font-size:13px; margin:12px 0 6px; }
    input, select, textarea{
      width:100%;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      font-size:14px;
      background:#fff;
      font-family:inherit;
    }
    textarea{ min-height:160px; resize:vertical; }

    .grid{ display:grid; grid-template-columns: 1fr 1fr; gap:12px; }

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
    .actions{ display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }

    @media(max-width:900px){
      .grid{ grid-template-columns:1fr; }
    }
  </style>
</head>

<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Edit Blog Post</h1>
        <div class="muted">Update safely (no delete).</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/blog/">← Back</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="msg err"><?php echo e($error); ?></div>
    <?php endif; ?>

    <section class="card">
      <form method="POST">

        <label for="title">Title *</label>
        <input id="title" name="title" type="text" required value="<?php echo e($post["title"]); ?>" />

        <label for="slug">Slug (URL)</label>
        <input id="slug" name="slug" type="text" value="<?php echo e($post["slug"]); ?>" />

        <label for="excerpt">Short Excerpt</label>
        <textarea id="excerpt" name="excerpt"><?php echo e($post["excerpt"]); ?></textarea>

        <label for="content">Full Content *</label>
        <textarea id="content" name="content" required><?php echo e($post["content"]); ?></textarea>

        <label for="featured_image">Featured Image URL (optional)</label>
        <input id="featured_image" name="featured_image" type="url" value="<?php echo e($post["featured_image"]); ?>" />

        <div class="grid">
          <div>
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="published" <?php echo ($post["status"]==="published")?"selected":""; ?>>Published</option>
              <option value="draft" <?php echo ($post["status"]==="draft")?"selected":""; ?>>Draft</option>
            </select>
          </div>

          <div>
            <label for="is_active">Active?</label>
            <select id="is_active" name="is_active">
              <option value="1" <?php echo ((int)$post["is_active"]===1)?"selected":""; ?>>Yes</option>
              <option value="0" <?php echo ((int)$post["is_active"]===0)?"selected":""; ?>>No</option>
            </select>
          </div>
        </div>

        <div class="grid">
          <div>
            <label for="sort_order">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="<?php echo (int)$post["sort_order"]; ?>" />
          </div>
          <div></div>
        </div>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Save Changes</button>
          <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/blog/">Cancel</a>
        </div>

      </form>
    </section>
  </main>
</body>
</html>
