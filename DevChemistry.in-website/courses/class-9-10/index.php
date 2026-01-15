<?php

  include __DIR__ . '/../../includes/config.php';

  $siteName = "DEV CHEMISTRY";
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/courses/class-9-10/";

?>

<?php
$meta_title = "Class 9–10 Foundation Coaching in Hansi | DEV CHEMISTRY";
$meta_description = "Class 9–10 foundation coaching in Hansi for Maths & Science. Build strong basics, confidence, and disciplined study routine.";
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
  "name":"Class 9–10 Foundation Coaching",
  "provider":{
    "@type":"EducationalOrganization",
    "@id":"<?= SITE_URL ?>/#organization"
  },
  "educationalCredentialAwarded":"Secondary Education Foundation"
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

    <section class="page-hero" aria-label="Class 9-10 introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>Class 9–10 Foundation Coaching</h1>
            <p class="lead">
              This program is built for students who want <strong>strong basics</strong> in <strong>Maths</strong> and <strong>Science</strong>,
              better confidence, and a disciplined routine.
            </p>
            <p class="lead" style="font-size:15px; margin-top:0;">
              Ideal if the student struggles with concepts, forgets quickly, or lacks consistency.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Check Foundation Batch</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Back to Courses</a>
            </div>

            <div class="badge-row" aria-label="Foundation highlights">
              <span class="badge">Maths + Science</span>
              <span class="badge">Concept clarity</span>
              <span class="badge">Confidence building</span>
              <span class="badge">Offline classroom</span>
            </div>
          </div>

          <aside class="hero-card" aria-label="What parents want for class 9-10">
            <div>
              <h2>What parents want (and we focus on)</h2>
              <p>Steady improvement with strong habits.</p>
              <ul>
                <li>Better marks in school exams</li>
                <li>Less fear of Maths & Science</li>
                <li>Regular practice + discipline</li>
                <li>Preparation for Class 11–12 ahead</li>
              </ul>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <section class="section" aria-label="How this foundation program helps">
      <div class="page-wrap">
        <h2 class="section-title">What improves in 4–8 weeks</h2>
        <p class="section-subtitle">
          Most students don’t need “more study hours”. They need the right structure and guidance.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>Concepts become clear</h3>
            <p>We simplify and build step-by-step so students stop guessing answers.</p>
            <ul class="list">
              <li>Basics strengthened</li>
              <li>Better understanding</li>
              <li>Less confusion in class</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Practice becomes regular</h3>
            <p>Students improve when practice becomes consistent—not random.</p>
            <ul class="list">
              <li>Homework habit</li>
              <li>Better speed</li>
              <li>Better accuracy</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Confidence increases</h3>
            <p>Confidence is built when students start getting questions right on their own.</p>
            <ul class="list">
              <li>Fear reduces</li>
              <li>Better test performance</li>
              <li>More motivation to study</li>
            </ul>
          </article>
        </div>

        <div class="cta-band" aria-label="Foundation CTA">
          <div>
            <h3>Want to confirm if Foundation is right?</h3>
            <p>
              Share the student’s class and current performance. We’ll guide the right starting level.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire Now</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Next step after class 10">
      <div class="page-wrap">
        <h2 class="section-title">After Class 10, the jump is big</h2>
        <p class="section-subtitle">
          A strong foundation makes Class 11–12 and competitive preparation much easier.
        </p>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/courses/class-11-12/">Explore Class 11–12</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/faqs/">Read FAQs</a>
        </div>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
