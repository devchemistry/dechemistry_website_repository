<?php
  $siteName = "DEV CHEMISTRY";
  $siteUrl  = "https://www.devchemistry.in"; // TODO: replace later
  $pageUrl  = $siteUrl . "/results/";

  include __DIR__ . '/../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Results & Achievements | DEV CHEMISTRY (Hansi)</title>
  <meta name="description" content="Results and achievements at DEV CHEMISTRY, Hansi. We share progress responsibly without fake ranks or exaggeration. Focus on steady improvement and strong fundamentals." />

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
      max-width:78ch;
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
      white-space:normal;
      text-align:center;
      max-width:100%;
    }
    .btn-primary{ background:var(--primary); color:#fff; }
    .btn-primary:hover{ background:var(--secondary); }
    .btn-outline{
      background:#fff;
      color:var(--primary);
      border-color: var(--border);
      border:1px solid var(--border);
    }
    .btn-outline:hover{ color:var(--secondary); border-color: rgba(10,125,178,0.55); }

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
      min-width:0;
    }

    .card h3{ margin:0 0 8px; font-size:16px; }
    .card p{ margin:0; color:var(--muted); font-size:14px; }

    .soft{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
    }

    .note{
      margin-top:16px;
      color:var(--muted);
      font-size:14px;
      max-width:80ch;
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

    <section class="page-hero" aria-label="Results introduction">
      <div class="page-wrap">
        <h1>Results & Achievements</h1>
        <p class="lead">
          We share achievements responsibly. No fake ranks, no exaggeration.
          Our focus is simple: students should improve steadily with strong fundamentals and discipline.
        </p>

        <div class="hero-actions">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire for Admission</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Explore Courses</a>
        </div>

        <p class="note">
          📌 This page will be updated with verified student achievements and progress highlights.
        </p>
      </div>
    </section>

    <section class="section" aria-label="Achievement highlights">
      <div class="page-wrap">
        <h2 style="margin:0 0 10px; font-size:28px;">What we track</h2>
        <p style="margin:0; color:var(--muted); max-width:78ch;">
          Instead of only showing “topper posters”, we focus on measurable progress.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>Board improvement</h3>
            <p>Better chapter completion, writing practice, and revision support.</p>
          </article>

          <article class="card" role="listitem">
            <h3>Competitive readiness</h3>
            <p>Concept clarity + practice discipline for JEE (Mains) / NEET.</p>
          </article>

          <article class="card" role="listitem">
            <h3>Consistency building</h3>
            <p>Students improve when routine becomes stable and guided.</p>
          </article>
        </div>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Check Batch Availability</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/faqs/">Read FAQs</a>
        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Parent reassurance">
      <div class="page-wrap">
        <h2 style="margin:0 0 10px; font-size:28px;">For parents who are worried</h2>
        <p style="margin:0; color:var(--muted); max-width:78ch;">
          If your child is currently struggling, the right structure can change outcomes.
          The goal is steady improvement, not pressure.
        </p>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
