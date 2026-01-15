<?php
include __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = db();

$siteUrl  = "https://www.devchemistry.in"; // TODO: replace later
$pageUrl  = $siteUrl . "/blog/";

$stmt = $pdo->prepare("
  SELECT id, title, slug, excerpt, featured_image, created_at
  FROM blog_posts
  WHERE status='published' AND is_active=1
  ORDER BY sort_order ASC, id DESC
  LIMIT 200
");
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Blog | DEV CHEMISTRY (Hansi)</title>
  <meta name="description" content="Helpful academic guidance and study strategies for JEE (Mains), NEET, and Board students (Classes 9–12) by DEV CHEMISTRY." />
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
      line-height:1.55;
      overflow-x:hidden;
    }
    .page-wrap{ max-width:1200px; margin:0 auto; padding:0 20px; }
    .section{ padding:56px 0; }

    .page-hero{
      padding:54px 0 42px;
      background:
        radial-gradient(1200px 500px at 15% 10%, rgba(10,125,178,0.10), transparent 55%),
        radial-gradient(900px 450px at 85% 15%, rgba(46,83,103,0.12), transparent 60%),
        #ffffff;
      border-bottom:1px solid var(--border);
    }

    h1{
      margin:0 0 12px;
      font-size:40px;
      line-height:1.08;
      letter-spacing:-0.6px;
    }
    .lead{
      margin:0;
      color:var(--muted);
      max-width:85ch;
      font-size:17px;
    }

    .grid{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap:16px;
      margin-top:20px;
    }

    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
      transition: transform 140ms ease, box-shadow 140ms ease, border-color 140ms ease;
      min-width:0;
    }
    .card:hover{
      transform: translateY(-2px);
      border-color: rgba(10,125,178,0.35);
      box-shadow: 0 12px 24px rgba(0,0,0,0.06);
    }

    .meta{
      font-size:13px;
      color:var(--muted);
      margin-top:6px;
    }

    .card h2{
      margin:0 0 10px;
      font-size:18px;
      line-height:1.25;
    }
    .card p{
      margin:0;
      color:var(--muted);
      font-size:14px;
    }

    .card a{
      text-decoration:none;
      color:inherit;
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

    .cta{
      margin-top:20px;
      display:flex;
      gap:12px;
      flex-wrap:wrap;
    }

    @media(max-width:980px){
      .grid{ grid-template-columns:1fr; }
    }
    @media(max-width:560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="Blog hero">
      <div class="page-wrap">
        <h1>Blog</h1>
        <p class="lead">
          Helpful guidance for students and parents preparing for <strong>JEE (Mains)</strong>, <strong>NEET</strong>,
          and <strong>Boards (Classes 9–12)</strong>. Clean clarity. No hype.
        </p>

        <div class="cta">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Get Course Guidance</a>
          <a class="btn" style="border:1px solid var(--border); color:var(--primary); background:#fff;" href="<?php echo BASE_URL; ?>/courses/">View Courses</a>
        </div>
      </div>
    </section>

    <section class="section" aria-label="Blog posts">
      <div class="page-wrap">

        <?php if (!$posts): ?>
          <p style="color:var(--muted);">No posts published yet. We will add content soon.</p>
        <?php else: ?>
          <div class="grid">
            <?php foreach ($posts as $p): ?>
              <article class="card">
                <a href="<?php echo BASE_URL; ?>/blog/post.php?slug=<?php echo urlencode($p["slug"]); ?>">
                  <h2><?php echo e($p["title"]); ?></h2>
                  <p><?php echo e($p["excerpt"]); ?></p>
                  <div class="meta">🕒 <?php echo e(substr((string)$p["created_at"], 0, 10)); ?></div>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
