<?php
  $siteName = "DEV CHEMISTRY";
  $siteUrl  = "https://www.devchemistry.in"; // TODO: replace later
  $pageUrl  = $siteUrl . "/faculty/";

  include __DIR__ . '/../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Faculty | DEV CHEMISTRY (Hansi)</title>
  <meta name="description" content="Meet the faculty at DEV CHEMISTRY, Hansi. Concept-focused teaching for Physics, Chemistry, Maths and Biology with disciplined classroom preparation for JEE, NEET and Boards." />

  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?php echo htmlspecialchars($pageUrl); ?>" />

  <link rel="icon" href="<?php echo BASE_URL; ?>/assets/favicon/favicon.ico" />
  <link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>/assets/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?php echo BASE_URL; ?>/assets/favicon/site.webmanifest" />

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="DEV CHEMISTRY" />
  <meta property="og:title" content="Faculty | DEV CHEMISTRY (Hansi)" />
  <meta property="og:description" content="Concept-focused teaching for JEE, NEET and Boards (Classes 9–12)." />
  <meta property="og:url" content="<?php echo htmlspecialchars($pageUrl); ?>" />
  <meta property="og:image" content="<?php echo htmlspecialchars($siteUrl); ?>/assets/images/logo.png" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Faculty | DEV CHEMISTRY" />
  <meta name="twitter:description" content="Meet the faculty team at DEV CHEMISTRY (Hansi)." />
  <meta name="twitter:image" content="<?php echo htmlspecialchars($siteUrl); ?>/assets/images/logo.png" />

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
    html{ scroll-behavior:smooth; }
    body{
      margin:0;
      font-family:"Source Sans 3", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.55;
      overflow-x:hidden;
    }
    .skip-link{ position:absolute; left:-999px; width:1px; height:1px; overflow:hidden; }
    .skip-link:focus{
      left:20px; top:12px; width:auto; height:auto;
      padding:10px 12px; background:#fff; border:1px solid var(--border);
      border-radius:10px; z-index:9999;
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

    .hero-grid{
      display:grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap:22px;
      align-items:stretch;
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
      max-width:75ch;
      font-size:17px;
    }

    .hero-actions{
      display:flex;
      flex-wrap:wrap;
      gap:12px;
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
      cursor:pointer;
      transition: transform 120ms ease, box-shadow 120ms ease, background 120ms ease, border-color 120ms ease;
      user-select:none;
      white-space:normal;
      text-align:center;
      max-width:100%;
    }
    .btn:active{ transform: translateY(1px); }
    .btn-primary{
      background:var(--primary);
      color:#fff;
      box-shadow: var(--shadow);
    }
    .btn-primary:hover{ background:var(--secondary); }
    .btn-outline{
      background:#fff;
      color:var(--primary);
      border-color: var(--border);
    }
    .btn-outline:hover{
      border-color: rgba(10,125,178,0.55);
      color: var(--secondary);
      box-shadow: 0 8px 18px rgba(0,0,0,0.06);
    }

    .hero-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: var(--shadow);
      min-width:0;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      gap:14px;
    }
    .hero-card h2{ margin:0; font-size:18px; }
    .hero-card p{ margin:0; color:var(--muted); font-size:14px; }
    .hero-card ul{
      margin:10px 0 0;
      padding-left:18px;
      color:var(--muted);
      font-size:14px;
      display:grid;
      gap:8px;
    }

    .section-title{
      margin:0 0 10px;
      font-size:28px;
      line-height:1.15;
      letter-spacing:-0.2px;
    }
    .section-subtitle{
      margin:0;
      max-width:78ch;
      color:var(--muted);
      font-size:16px;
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
    .card h3{ margin:0 0 8px; font-size:16px; }
    .card p{ margin:0 0 12px; color:var(--muted); font-size:14px; }
    .list{
      margin:0;
      padding-left:18px;
      color:var(--muted);
      display:grid;
      gap:8px;
      font-size:14px;
    }

    .soft{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
    }

    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .grid{ grid-template-columns: 1fr; }
    }
    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="Faculty introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>Faculty</h1>
            <p class="lead">
              Parents usually don’t want “fancy words”. They want one simple thing:
              <strong>the student should understand clearly and improve steadily.</strong>
            </p>
            <p class="lead" style="font-size:15px; margin-top:0;">
              Our teaching is concept-first, practice-based, and structured for long-term progress.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire for Admission</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Explore Courses</a>
            </div>
          </div>

          <aside class="hero-card" aria-label="Teaching approach">
            <div>
              <h2>Teaching approach</h2>
              <p>Simple, consistent, and exam-aligned.</p>
              <ul>
                <li>Concept clarity before shortcuts</li>
                <li>Regular practice and revision</li>
                <li>Discipline and study routine</li>
                <li>Support for weak chapters</li>
              </ul>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <section class="section" aria-label="Faculty list">
      <div class="page-wrap">
        <h2 class="section-title">Subject guidance</h2>
        <p class="section-subtitle">
          Below is a clear subject-wise structure. We will add detailed profiles later (optional).
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>Physics</h3>
            <p>Concepts + numericals with step-by-step problem solving.</p>
            <ul class="list">
              <li>Basics strengthened</li>
              <li>Question practice</li>
              <li>Revision planning</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Chemistry</h3>
            <p>Balanced focus on understanding, NCERT alignment, and practice.</p>
            <ul class="list">
              <li>Concept clarity</li>
              <li>Regular practice</li>
              <li>Exam-phase revision</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Mathematics / Biology</h3>
            <p>Strong fundamentals and consistent practice for steady improvement.</p>
            <ul class="list">
              <li>Foundation building</li>
              <li>Accuracy focus</li>
              <li>Better confidence</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Parent reassurance">
      <div class="page-wrap">
        <h2 class="section-title">A note for parents</h2>
        <p class="section-subtitle">
          If your child is struggling right now, it does not mean they can’t improve.
          With the right structure, students progress steadily.
        </p>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Talk to Us</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/faqs/">Read FAQs</a>
        </div>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
