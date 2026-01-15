<?php

  include __DIR__ . '/../../includes/config.php';

  $siteName = "DEV CHEMISTRY";
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/courses/class-11-12/";

?>

<?php
$meta_title = "Class 11–12 Boards Coaching in Hansi | DEV CHEMISTRY";
$meta_description = "Class 11–12 boards coaching in Hansi with strong concept clarity, disciplined practice, and revision planning.";
$canonical_url = $pageUrl;
$meta_robots = "index,follow";
?>


<!DOCTYPE html>
<html lang="en">

<head>
<?php include __DIR__ . '/../../includes/head-common.php'; ?>
    <script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Course",
  "name":"Class 11–12 Boards Coaching",
  "provider":{
    "@type":"EducationalOrganization",
    "@id":"<?= SITE_URL ?>/#organization"
  }
}
</script>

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
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/../../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="Class 11-12 introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>Class 11–12 Boards Coaching</h1>
            <p class="lead">
              Class 11–12 is where students need strong concepts + consistent practice.
              We focus on building a stable routine so the student performs well in Boards and stays prepared for competitive goals.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Check Class 11–12 Batches</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Back to Courses</a>
            </div>

            <div class="badge-row" aria-label="Class 11-12 highlights">
              <span class="badge">Boards focused</span>
              <span class="badge">Concept clarity</span>
              <span class="badge">Practice + revision</span>
              <span class="badge">Offline classroom</span>
            </div>
          </div>

          <aside class="hero-card" aria-label="Who this is for">
            <div>
              <h2>Who this program is for</h2>
              <p>Best for students who want structure and consistency.</p>
              <ul>
                <li>Class 11 students building basics</li>
                <li>Class 12 students targeting Boards</li>
                <li>Students who need routine & guidance</li>
                <li>Students aligning Boards with JEE/NEET</li>
              </ul>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <section class="section" aria-label="Program benefits">
      <div class="page-wrap">
        <h2 class="section-title">What improves with a structured plan</h2>
        <p class="section-subtitle">
          Most students fail because of inconsistency—not because they are weak. We fix the system first.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>Clear chapter completion</h3>
            <p>Students know what to study and when—no confusion.</p>
            <ul class="list">
              <li>Topic-by-topic progress</li>
              <li>Homework + checking</li>
              <li>Better school performance</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Practice becomes regular</h3>
            <p>Boards require writing practice and accuracy.</p>
            <ul class="list">
              <li>Question practice</li>
              <li>Revision cycles</li>
              <li>Better confidence</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Revision before exams</h3>
            <p>Students panic when revision is missing. We keep revision planned.</p>
            <ul class="list">
              <li>Exam-phase support</li>
              <li>Weak topic strengthening</li>
              <li>Better final scores</li>
            </ul>
          </article>
        </div>

        <div class="cta-band" aria-label="Boards CTA">
          <div>
            <h3>Want to align Boards with JEE/NEET?</h3>
            <p>
              We can guide the student based on stream and target exam so they don’t waste time.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Get Guidance</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Explore competitive programs">
      <div class="page-wrap">
        <h2 class="section-title">Also exploring competitive exams?</h2>
        <p class="section-subtitle">
          You can explore our dedicated programs below.
        </p>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/courses/jee/">JEE Coaching</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/neet/">NEET Coaching</a>
        </div>
      </div>
    </section>



  </main>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
