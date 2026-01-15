<?php
  include __DIR__ . '/../includes/config.php';

  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/about/";
?>

<?php
  $meta_title = "About DEV CHEMISTRY | Coaching Institute in Hansi";
  $meta_description = "DEV CHEMISTRY is an offline classroom coaching institute in Hansi, Haryana for JEE (Mains), NEET, and Board exams (Classes 9–12). Structured preparation, disciplined routine, and concept-first teaching.";
  $canonical_url = $pageUrl;
  $meta_robots = "index,follow";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/../includes/head-common.php'; ?>

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Page CSS (same system as Courses page) -->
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

    .skip-link{
      position:absolute;
      left:-999px;
      top:auto;
      width:1px;
      height:1px;
      overflow:hidden;
    }
    .skip-link:focus{
      left:20px;
      top:12px;
      width:auto;
      height:auto;
      padding:10px 12px;
      background:#fff;
      border:1px solid var(--border);
      border-radius:10px;
      z-index:9999;
    }

    .page-wrap{
      max-width:1200px;
      margin:0 auto;
      padding:0 20px;
    }

    .section{
      padding:56px 0;
    }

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
      gap:10px;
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
    }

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

    .badge-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:16px;
    }

    .badge{
      display:inline-flex;
      align-items:center;
      padding:8px 12px;
      border:1px solid var(--border);
      background:rgba(255,255,255,0.75);
      border-radius:999px;
      font-size:14px;
      color:var(--primary);
    }

    .hero-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: var(--shadow);
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      gap:14px;
    }

    .hero-card h2{
      margin:0;
      font-size:18px;
    }

    .hero-card p{
      margin:0;
      color:var(--muted);
      font-size:14px;
    }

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

    .compare-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:18px;
      margin-top:18px;
    }

    .box{
      background:#fff;
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
    }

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

    .cta-band{
      background: linear-gradient(135deg, rgba(46,83,103,0.12), rgba(10,125,178,0.10));
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:22px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:18px;
      margin-top:18px;
    }

    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .compare-grid{ grid-template-columns: 1fr; }
      .cta-band{ flex-direction:column; align-items:flex-start; }
    }

    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>

  <!-- Schema -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"AboutPage",
    "name":"About DEV CHEMISTRY",
    "url":"<?= htmlspecialchars($pageUrl) ?>",
    "about":{
      "@type":"EducationalOrganization",
      "@id":"<?= SITE_URL ?>/#organization"
    }
  }
  </script>

</head>

<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main id="main-content">

<!-- HERO -->
<section class="page-hero">
  <div class="page-wrap">
    <div class="hero-grid">

      <div>
        <h1>About DEV CHEMISTRY</h1>
        <p class="lead">
          DEV CHEMISTRY is an offline classroom coaching institute in <strong>Hansi, Haryana</strong>,
          focused on academic preparation for <strong>JEE (Mains)</strong>, <strong>NEET</strong>,
          and <strong>Board examinations (Classes 9–12)</strong>.
        </p>
        <p class="lead" style="font-size:15px;">
          We work with students during the years where structure, discipline,
          and correct guidance matter the most.
        </p>

        <div class="hero-actions">
          <a class="btn btn-primary" href="<?= BASE_URL ?>/contact/">Contact for Guidance</a>
          <a class="btn btn-outline" href="<?= BASE_URL ?>/courses/">View Courses</a>
        </div>

        <div class="badge-row">
          <span class="badge">Offline classroom coaching</span>
          <span class="badge">Classes 9–12</span>
          <span class="badge">JEE • NEET • Boards</span>
          <span class="badge">Hansi & nearby areas</span>
        </div>
      </div>

      <aside class="hero-card">
        <div>
          <h2>What we focus on</h2>
          <p>Parents usually come to us for clarity and stability.</p>
          <ul>
            <li>Strong concept foundation</li>
            <li>Disciplined classroom routine</li>
            <li>Regular practice and revision</li>
            <li>Clear academic direction</li>
          </ul>
        </div>
      </aside>

    </div>
  </div>
</section>

<!-- APPROACH -->
<section class="section">
  <div class="page-wrap">
    <h2 class="section-title">Our academic approach</h2>
    <p class="section-subtitle">
      Students improve when confusion is removed and preparation becomes structured.
    </p>

    <div class="compare-grid">
      <div class="box">
        <h3>Inside the classroom</h3>
        <ul class="list">
          <li>Concept-first teaching aligned with syllabus</li>
          <li>Topic-wise practice and homework</li>
          <li>Clear explanation without shortcuts</li>
          <li>Revision before exams</li>
        </ul>
      </div>

      <div class="box">
        <h3>Support outside class</h3>
        <ul class="list">
          <li>Guidance for weak students</li>
          <li>Study discipline and routine building</li>
          <li>Clarity on what to study next</li>
          <li>Parent communication when needed</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- WHO WE TEACH -->
<section class="section soft">
  <div class="page-wrap">
    <h2 class="section-title">Who we work with</h2>
    <p class="section-subtitle">
      Our students may start at different levels, but the goal is the same — steady improvement.
    </p>

    <ul class="list" style="margin-top:16px;">
      <li>Class 9–10 students building Maths & Science basics</li>
      <li>Class 11–12 students preparing for Boards</li>
      <li>Students aligning Boards with JEE or NEET</li>
    </ul>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="page-wrap">
    <div class="cta-band">
      <div>
        <h3>Thinking about joining?</h3>
        <p>
          The right starting level matters. Share the student’s class and goal,
          and we will guide you honestly.
        </p>
      </div>
      <div>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/contact/">Speak to Us</a>
      </div>
    </div>
  </div>
</section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
