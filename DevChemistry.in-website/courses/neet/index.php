<?php

  include __DIR__ . '/../../includes/config.php';

  $siteName = "DEV CHEMISTRY";
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/courses/neet/";

?>

<?php
$meta_title = "NEET Coaching in Hansi | DEV CHEMISTRY";
$meta_description = "Offline NEET coaching in Hansi for Class 11–12 & droppers. NCERT-first learning, structured practice, revision plan, and disciplined preparation.";
$canonical_url = $pageUrl;
$meta_robots = "index,follow";
?>


<!DOCTYPE html>
<html lang="en">

<head>
<?php include __DIR__ . '/../../includes/head-common.php'; ?>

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
    .skip-link{
      position:absolute; left:-999px; top:auto; width:1px; height:1px; overflow:hidden;
    }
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

    .badge-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:16px;
    }
    .badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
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
    .hero-mini-links{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:8px;
    }
    .hero-mini-links a{
      font-size:14px;
      text-decoration:none;
      color:var(--secondary);
      font-weight:700;
    }
    .hero-mini-links a:hover{ text-decoration:underline; }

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
      min-width:0;
    }
    .cta-band h3{ margin:0 0 6px; font-size:18px; }
    .cta-band p{ margin:0; color:var(--muted); font-size:14px; max-width:70ch; }

    .cta-note{
      margin-top:12px;
      color:var(--muted);
      font-size:14px;
    }

    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .grid{ grid-template-columns: 1fr; }
      .cta-band{ flex-direction:column; align-items:flex-start; }
    }
    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>

  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"Course",
    "name":"NEET Coaching",
    "provider":{
  "@type":"EducationalOrganization",
  "@id":"<?php echo SITE_URL; ?>/#organization"
},
    "description":"Offline NEET coaching in Hansi for Class 11–12 and droppers with NCERT-first learning, structured practice, and revision planning.",
    "educationalCredentialAwarded":"NEET Preparation"
  }
  </script>
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/../../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="NEET course introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>NEET Coaching (Offline) in Hansi</h1>
            <p class="lead">
              NEET preparation needs <strong>NCERT clarity</strong>, consistent practice, and revision discipline.
              At <strong>DEV CHEMISTRY</strong>, we focus on building strong concepts first—then increasing speed and accuracy.
            </p>
            <p class="lead" style="font-size:15px; margin-top:0;">
              Best for: <strong>Class 11</strong>, <strong>Class 12</strong>, and <strong>Droppers</strong>.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Check NEET Batch Availability</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Back to Courses</a>
            </div>

            <div class="badge-row" aria-label="NEET highlights">
              <span class="badge">PCB Focus</span>
              <span class="badge">NCERT-first</span>
              <span class="badge">Practice + Revision Plan</span>
              <span class="badge">Offline classroom</span>
            </div>

            <p class="cta-note">
              Parents usually ask: “Will my child improve if basics are weak?”  
              ✅ Yes—our approach starts from the foundation and builds steadily.
            </p>
          </div>

          <aside class="hero-card" aria-label="NEET structure summary">
            <div>
              <h2>What you get in this program</h2>
              <p>Designed for steady improvement with clarity and consistency.</p>
              <ul>
                <li>Concept-based teaching (NCERT aligned)</li>
                <li>Regular practice questions + homework</li>
                <li>Revision support before exams</li>
                <li>Guidance for weak chapters</li>
              </ul>
            </div>

            <div class="hero-mini-links">
              <a href="<?php echo BASE_URL; ?>/faqs/">FAQs</a>
              <a href="<?php echo BASE_URL; ?>/faculty/">Faculty</a>
              <a href="<?php echo BASE_URL; ?>/contact/">Contact</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <section class="section" aria-label="How we teach NEET">
      <div class="page-wrap">
        <h2 class="section-title">How NEET preparation works here</h2>
        <p class="section-subtitle">
          The goal is simple: students should be able to solve questions confidently—not just “remember answers”.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>1) Concept clarity first</h3>
            <p>We ensure the student understands the “why” behind every concept.</p>
            <ul class="list">
              <li>Strong basics for Physics & Chemistry</li>
              <li>NCERT-aligned Biology learning</li>
              <li>Less confusion, better retention</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>2) Practice that improves scores</h3>
            <p>Practice is planned, not random. Weak areas get more attention.</p>
            <ul class="list">
              <li>Topic-wise practice questions</li>
              <li>Homework + checking</li>
              <li>Speed + accuracy focus</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>3) Revision that sticks</h3>
            <p>Students forget when revision is missing. We fix that.</p>
            <ul class="list">
              <li>Chapter-wise revision cycles</li>
              <li>Exam-phase support</li>
              <li>Better confidence under pressure</li>
            </ul>
          </article>
        </div>

        <div class="cta-band" aria-label="NEET enquiry call to action">
          <div>
            <h3>Want to know the right starting level?</h3>
            <p>
              Tell us the student’s class + target year. We will guide the correct batch and preparation plan.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire for NEET Admission</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Support for weak students">
      <div class="page-wrap">
        <h2 class="section-title">If basics are weak, don’t worry</h2>
        <p class="section-subtitle">
          Many students join with gaps. The key is a structured approach and discipline.
        </p>

        <div class="grid" role="list" style="grid-template-columns:repeat(2,1fr);">
          <article class="card" role="listitem">
            <h3>Common issues we fix</h3>
            <ul class="list">
              <li>Fear of Physics numericals</li>
              <li>Confusion in Chemistry formulas</li>
              <li>Biology “reading but forgetting” problem</li>
              <li>Inconsistent study routine</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>What parents can expect</h3>
            <ul class="list">
              <li>Clear plan for improvement</li>
              <li>Discipline + consistency building</li>
              <li>Better exam confidence</li>
              <li>Proper guidance on what to do next</li>
            </ul>
          </article>
        </div>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Talk to Us</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/jee/">Explore JEE Coaching</a>
        </div>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
