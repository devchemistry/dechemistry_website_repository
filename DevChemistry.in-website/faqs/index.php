<?php
  $siteName = "DEV CHEMISTRY";
  $siteUrl  = "https://www.devchemistry.in"; // TODO: replace later
  $pageUrl  = $siteUrl . "/faqs/";

  require_once __DIR__ . '/../includes/config.php';
  require_once __DIR__ . '/../includes/db.php';
  require_once __DIR__ . '/../includes/helpers.php';

  $pdo = db();

  // Fetch active FAQs
  $stmt = $pdo->query("
    SELECT id, question, answer, category
    FROM faqs
    WHERE is_active=1
    ORDER BY sort_order ASC, id DESC
  ");
  $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Group by category
  $groups = [];
  foreach ($faqs as $f) {
    $cat = trim($f["category"] ?? "");
    if ($cat === "") $cat = "General";
    if (!isset($groups[$cat])) $groups[$cat] = [];
    $groups[$cat][] = $f;
  }

  $categories = array_keys($groups);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>FAQs | DEV CHEMISTRY (Hansi)</title>
  <meta name="description" content="Frequently asked questions about admissions, batches, fees, course structure and student support at DEV CHEMISTRY (Hansi)." />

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
      margin:0 0 14px;
      color:var(--muted);
      max-width:85ch;
      font-size:17px;
    }

    .grid{
      display:grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap:18px;
      margin-top:18px;
      align-items:start;
    }

    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
      min-width:0;
    }

    .tabs{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:14px;
    }

    .tab{
      border:1px solid var(--border);
      background:#fff;
      color:var(--primary);
      font-weight:800;
      padding:8px 12px;
      border-radius:999px;
      cursor:pointer;
      font-size:14px;
    }
    .tab.active{
      border-color: rgba(10,125,178,0.55);
      color: var(--secondary);
    }

    .faq-item{
      border:1px solid var(--border);
      border-radius:12px;
      overflow:hidden;
      margin-top:12px;
      background:#fff;
    }

    .faq-q{
      width:100%;
      text-align:left;
      background:#fff;
      border:none;
      padding:14px 14px;
      cursor:pointer;
      font-weight:900;
      font-size:15px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
    }

    .faq-a{
      padding:0 14px 14px;
      color:var(--muted);
      font-size:14px;
      display:none;
      white-space:pre-wrap;
      word-break:break-word;
    }

    .faq-item.open .faq-a{ display:block; }

    .chev{
      font-weight:900;
      color:var(--secondary);
      flex:0 0 auto;
    }

    .actions{
      display:flex;
      flex-wrap:wrap;
      gap:12px;
      margin-top:12px;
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

    @media (max-width: 980px){
      .grid{ grid-template-columns: 1fr; }
    }
    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="FAQs">
      <div class="page-wrap">
        <h1>FAQs</h1>
        <p class="lead">
          Parents usually want clarity on <strong>batches</strong>, <strong>fees</strong>, <strong>schedule</strong>,
          and how we support students who are behind. Here are the answers.
        </p>

        <div class="grid">

          <!-- LEFT -->
          <div class="card">
            <h2 style="margin:0 0 8px; font-size:18px;">Browse by category</h2>

            <?php if (!$faqs): ?>
              <p style="margin:0; color:var(--muted);">
                FAQs will be added soon. For quick guidance, please contact us.
              </p>
            <?php else: ?>

              <div class="tabs" id="faqTabs">
                <?php foreach ($categories as $i => $cat): ?>
                  <button class="tab <?php echo ($i === 0) ? "active" : ""; ?>"
                          type="button"
                          data-cat="<?php echo e($cat); ?>">
                    <?php echo e($cat); ?>
                  </button>
                <?php endforeach; ?>
              </div>

              <?php foreach ($groups as $cat => $items): ?>
                <div class="faq-group" data-group="<?php echo e($cat); ?>" style="<?php echo ($cat === $categories[0]) ? "" : "display:none;"; ?>">
                  <?php foreach ($items as $f): ?>
                    <div class="faq-item">
                      <button class="faq-q" type="button">
                        <span><?php echo e($f["question"]); ?></span>
                        <span class="chev">+</span>
                      </button>
                      <div class="faq-a"><?php echo e($f["answer"]); ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>

            <?php endif; ?>
          </div>

          <!-- RIGHT -->
          <aside class="card">
            <h2 style="margin:0 0 8px; font-size:18px;">Still unsure?</h2>
            <p style="margin:0 0 12px; color:var(--muted); font-size:14px;">
              Share the student’s <strong>class</strong> and <strong>target exam</strong>.
              We will guide the correct course and starting level.
            </p>

            <div class="actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Contact for Admission</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">View Courses</a>
            </div>

            <p style="margin:12px 0 0; color:var(--muted); font-size:13px;">
              ✅ No pressure, only clarity.
            </p>
          </aside>

        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Final reassurance">
      <div class="page-wrap">
        <h2 style="margin:0 0 10px; font-size:28px;">If you want faster guidance</h2>
        <p style="margin:0; color:var(--muted); max-width:85ch;">
          The fastest way is to contact us and share the student’s class + goal (Boards / JEE / NEET).
          We’ll tell you the correct next step.
        </p>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script>
    (function(){
      // Accordion
      document.querySelectorAll(".faq-q").forEach(btn=>{
        btn.addEventListener("click", ()=>{
          const item = btn.closest(".faq-item");
          if(!item) return;

          const open = item.classList.contains("open");
          item.classList.toggle("open");

          const chev = btn.querySelector(".chev");
          if(chev) chev.textContent = open ? "+" : "−";
        });
      });

      // Tabs
      const tabs = document.querySelectorAll(".tab");
      const groups = document.querySelectorAll(".faq-group");

      tabs.forEach(tab=>{
        tab.addEventListener("click", ()=>{
          const cat = tab.getAttribute("data-cat");

          tabs.forEach(t=>t.classList.remove("active"));
          tab.classList.add("active");

          groups.forEach(g=>{
            g.style.display = (g.getAttribute("data-group") === cat) ? "" : "none";
          });
        });
      });
    })();
  </script>
</body>
</html>
