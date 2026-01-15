<?php
  include __DIR__ . '/../includes/config.php';
  require_once __DIR__ . '/../includes/db.php';

  $siteUrl  = "https://www.devchemistry.in"; // TODO: replace later
  $pageUrl  = $siteUrl . "/resources/";

  $pdo = db();

  // ----------------------------
  // Fetch active categories
  // ----------------------------
  $stmt = $pdo->query("
    SELECT id, name
    FROM resource_categories
    WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
  ");
  $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // ----------------------------
  // Fetch active + published resources
  // ----------------------------
  $stmt = $pdo->query("
    SELECT
      r.id,
      r.title,
      r.description,
      r.category_id,
      r.type,
      r.url,
      r.file_path,
      r.class_level,
      r.exam,
      r.force_download,
      r.sort_order
    FROM resources r
    WHERE r.is_active = 1
      AND r.status = 'published'
    ORDER BY r.sort_order ASC, r.id DESC
  ");
  $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Group resources by category_id
  $resourcesByCat = [];
  foreach ($resources as $r) {
    $cid = (int)$r["category_id"];
    if (!isset($resourcesByCat[$cid])) $resourcesByCat[$cid] = [];
    $resourcesByCat[$cid][] = $r;
  }

  // Pick default active tab
  $defaultCatId = 0;
  if (!empty($categories)) {
    $defaultCatId = (int)$categories[0]["id"];
  }

  function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
  }

  function resource_button($r) {
    $type = $r["type"];
    $title = $r["title"];

    if ($type === "link") {
      $href = trim((string)$r["url"]);
      if ($href === "") return "";
      return '<a class="btn btn-outline" target="_blank" rel="noopener" href="'.e($href).'">Open Link</a>';
    }

    // PDF
    $path = trim((string)$r["file_path"]);
    if ($path === "") return "";

    // NOTE: we are skipping download.php for now (as per your request)
    // Force download is handled by browser behavior / server headers later.
    $href = BASE_URL . $path;

    return '<a class="btn btn-primary" target="_blank" rel="noopener" href="'.e($href).'">Open PDF</a>';
  }

  function tag_html($label) {
    if (!$label) return "";
    return '<span class="tag">'.e($label).'</span>';
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Resources | DEV CHEMISTRY (Hansi)</title>
  <meta name="description" content="Academic resources by DEV CHEMISTRY for JEE (Mains), NEET, and Board students (Classes 9–12). Topic-wise notes, practice guidance, and revision support." />

  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?php echo e($pageUrl); ?>" />

  <!-- Favicons -->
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

    /* Page wrapper (same pattern as Contact page) */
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
      margin:0 0 14px;
      color:var(--muted);
      max-width:85ch;
      font-size:17px;
    }

    .hero-actions{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-top:14px;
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
      max-width:100%;
      cursor:pointer;
    }

    .btn-primary{ background:var(--primary); color:#fff; }
    .btn-primary:hover{ background:var(--secondary); }

    .btn-outline{
      background:#fff;
      color:var(--primary);
      border:1px solid var(--border);
    }
    .btn-outline:hover{ color:var(--secondary); border-color: rgba(10,125,178,0.55); }

    .soft{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
    }

    /* Tabs */
    .tabs{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:16px;
    }

    .tab-btn{
      border:1px solid var(--border);
      background:#fff;
      color:var(--primary);
      padding:10px 12px;
      border-radius:999px;
      font-weight:800;
      font-size:14px;
      cursor:pointer;
      transition: border-color 160ms ease, color 160ms ease, background 160ms ease;
    }

    .tab-btn:hover{
      border-color: rgba(10,125,178,0.55);
      color: var(--secondary);
    }

    .tab-btn.active{
      background: rgba(10,125,178,0.10);
      border-color: rgba(10,125,178,0.45);
      color: var(--secondary);
    }

    /* Cards grid */
    .grid{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap:14px;
      margin-top:18px;
      align-items:stretch;
    }

    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
      min-width:0;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .card h3{
      margin:0;
      font-size:16px;
      line-height:1.25;
    }

    .card p{
      margin:0;
      color:var(--muted);
      font-size:14px;
      line-height:1.45;
    }

    .meta-row{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:2px;
    }

    .tag{
      display:inline-flex;
      align-items:center;
      padding:6px 10px;
      border-radius:999px;
      font-size:12px;
      font-weight:800;
      border:1px solid var(--border);
      background:#fff;
      color:var(--primary);
    }

    .card-actions{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:auto;
      padding-top:6px;
    }

    .empty-box{
      margin-top:16px;
      padding:16px;
      border:1px dashed rgba(46,83,103,0.35);
      border-radius:14px;
      background:#fff;
      color:var(--muted);
      font-size:14px;
    }

    @media (max-width: 980px){
      .grid{ grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
      .grid{ grid-template-columns: 1fr; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <!-- HERO -->
    <section class="page-hero" aria-label="Resources hero">
      <div class="page-wrap">
        <h1>Resources</h1>
        <p class="lead">
          Topic-wise PDFs, notes, and useful learning links for <strong>JEE</strong>, <strong>NEET</strong> and <strong>Boards</strong> (Classes 9–12).
          We update this section regularly to support students with the right practice material.
        </p>

        <div class="hero-actions">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire for Guidance</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">View Courses</a>
        </div>

        <!-- Category Tabs -->
        <div class="tabs" role="tablist" aria-label="Resource Categories">
          <?php if (!$categories): ?>
            <div class="empty-box">No categories found. Please add categories from Admin → Resources → Categories.</div>
          <?php else: ?>
            <?php foreach ($categories as $cat): ?>
              <?php $cid = (int)$cat["id"]; ?>
              <button
                type="button"
                class="tab-btn <?php echo ($cid === $defaultCatId) ? "active" : ""; ?>"
                data-tab="<?php echo $cid; ?>"
                role="tab"
                aria-selected="<?php echo ($cid === $defaultCatId) ? "true" : "false"; ?>"
              >
                <?php echo e($cat["name"]); ?>
              </button>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- CONTENT -->
    <section class="section soft" aria-label="Resources list">
      <div class="page-wrap">

        <?php if ($categories): ?>
          <?php foreach ($categories as $cat): ?>
            <?php
              $cid = (int)$cat["id"];
              $items = $resourcesByCat[$cid] ?? [];
            ?>

            <div class="tab-panel" data-panel="<?php echo $cid; ?>" style="<?php echo ($cid === $defaultCatId) ? "" : "display:none;"; ?>">
              <h2 style="margin:0 0 8px; font-size:26px;"><?php echo e($cat["name"]); ?></h2>
              <p style="margin:0; color:var(--muted); max-width:90ch;">
                Carefully selected resources to strengthen concepts and improve practice.
              </p>

              <?php if (!$items): ?>
                <div class="empty-box">
                  No resources added in this category yet.
                  <br><br>
                  Admin can add resources from: <strong>dc-admin → Resources → Add Resource</strong>.
                </div>
              <?php else: ?>
                <div class="grid" style="margin-top:14px;">
                  <?php foreach ($items as $r): ?>
                    <article class="card" aria-label="Resource item">
                      <h3><?php echo e($r["title"]); ?></h3>

                      <?php if (!empty($r["description"])): ?>
                        <p><?php echo e($r["description"]); ?></p>
                      <?php else: ?>
                        <p>
                          This resource is available for practice & revision.
                        </p>
                      <?php endif; ?>

                      <div class="meta-row">
                        <?php
                          echo tag_html($r["type"] === "pdf" ? "PDF" : "Link");
                          echo tag_html($r["class_level"] ? ("Class " . $r["class_level"]) : "");
                          echo tag_html($r["exam"] ?: "");
                        ?>
                      </div>

                      <div class="card-actions">
                        <?php echo resource_button($r); ?>
                        <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/contact/">Need Help?</a>
                      </div>
                    </article>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>

          <?php endforeach; ?>
        <?php endif; ?>

      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script>
    // Tabs logic
    (function(){
      const tabButtons = document.querySelectorAll(".tab-btn");
      const panels = document.querySelectorAll(".tab-panel");

      function activateTab(id){
        tabButtons.forEach(btn => {
          const isActive = btn.getAttribute("data-tab") === String(id);
          btn.classList.toggle("active", isActive);
          btn.setAttribute("aria-selected", isActive ? "true" : "false");
        });

        panels.forEach(panel => {
          const show = panel.getAttribute("data-panel") === String(id);
          panel.style.display = show ? "" : "none";
        });
      }

      tabButtons.forEach(btn => {
        btn.addEventListener("click", function(){
          activateTab(this.getAttribute("data-tab"));
        });
      });
    })();
  </script>
</body>
</html>
