<?php
include __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = db();

$slug = trim(get("slug", ""));
if ($slug === "") {
  http_response_code(404);
  die("Post not found.");
}

$stmt = $pdo->prepare("
  SELECT *
  FROM blog_posts
  WHERE slug=? AND status='published' AND is_active=1
  LIMIT 1
");
$stmt->execute([$slug]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
  http_response_code(404);
  die("Post not found.");
}

$siteUrl  = "https://www.devchemistry.in"; // TODO
$pageUrl  = $siteUrl . "/blog/post.php?slug=" . urlencode($slug);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo e($post["title"]); ?> | DEV CHEMISTRY</title>
  <meta name="description" content="<?php echo e($post["excerpt"]); ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?php echo htmlspecialchars($pageUrl); ?>" />

  <link rel="icon" href="<?php echo BASE_URL; ?>/assets/favicon/favicon.ico" />
  <link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>/assets/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?php echo BASE_URL; ?>/assets/favicon/site.webmanifest" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --primary:#2E5367;
      --secondary:#0A7DB2;
      --bg:#ffffff;
      --text:#1f2937;
      --muted:#6b7280;
      --border:#e5e7eb;
      --card:#ffffff;
      --soft:#f6f8fa;
      --shadow: 0 10px 25px rgba(0,0,0,0.06);
      --radius: 14px;
    }
    *{ box-sizing:border-box; }
    body{
      margin:0;
      font-family:"Source Sans 3", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.7;
      overflow-x:hidden;
    }
    .page-wrap{ max-width:900px; margin:0 auto; padding:0 20px; }
    .section{ padding:46px 0; }

    .topbar{
      border-bottom:1px solid var(--border);
      background:#fff;
    }

    h1{
      margin:0 0 10px;
      font-size:34px;
      line-height:1.15;
      letter-spacing:-0.4px;
    }
    .meta{
      color:var(--muted);
      font-size:14px;
      margin-bottom:16px;
    }

    .content{
      background:#fff;
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .content p{ margin:0 0 14px; color:#374151; font-size:16px; }
    .content h2{ margin:18px 0 10px; font-size:20px; }
    .content ul{ margin:0 0 14px; padding-left:18px; }

    a{ color:var(--secondary); font-weight:700; text-decoration:none; }
    a:hover{ text-decoration:underline; }

    .actions{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-top:18px;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:12px 16px;
      border-radius:10px;
      border:1px solid transparent;
      text-decoration:none;
      font-weight:700;
      font-size:15px;
      white-space:normal;
      text-align:center;
    }
    .btn-primary{ background:var(--primary); color:#fff; }
    .btn-primary:hover{ background:var(--secondary); }
    .btn-outline{
      background:#fff;
      color:var(--primary);
      border:1px solid var(--border);
    }
    .btn-outline:hover{ color:var(--secondary); border-color: rgba(10,125,178,0.55); }

    @media(max-width:560px){
      h1{ font-size:28px; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <section class="section" aria-label="Blog post">
      <div class="page-wrap">

        <div style="margin-bottom:12px;">
          <a href="<?php echo BASE_URL; ?>/blog/">← Back to Blog</a>
        </div>

        <h1><?php echo e($post["title"]); ?></h1>
        <div class="meta">
          Published: <?php echo e(substr((string)$post["created_at"], 0, 10)); ?>
        </div>

        <article class="content">
          <?php
            // simple safe formatting: convert new lines to <br>
            echo nl2br(e($post["content"]));
          ?>
        </article>

        <div class="actions">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Contact for Admission</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">View Courses</a>
        </div>

      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
