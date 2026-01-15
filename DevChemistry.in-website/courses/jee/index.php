<?php

  include __DIR__ . '/../../includes/config.php';

  $siteName = "DEV CHEMISTRY";
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/courses/JEE/";

?>

<?php
$meta_title = "JEE (Mains) Coaching in Hansi | DEV CHEMISTRY";

$meta_description = "Offline JEE (Mains) coaching in Hansi by DEV CHEMISTRY. Structured PCM preparation with concept clarity, regular practice, revision planning, and parent-first guidance.";

$canonical_url = $pageUrl;

$meta_robots = "index,follow";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/../../includes/head-common.php'; ?>

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Page CSS (kept inside this file as requested) -->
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

    a{ color:inherit; }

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
      color:var(--text);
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
      white-space: normal;
      text-align:center;
      min-width: 0;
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
      max-width:82ch;
      color:var(--muted);
      font-size:16px;
    }

    .grid-3{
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

    .card h3{
      margin:0 0 8px;
      font-size:16px;
    }

    .card p{
      margin:0 0 12px;
      color:var(--muted);
      font-size:14px;
    }

    .meta{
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

    .two-col{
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
      min-width:0;
    }

    .box h3{
      margin:0 0 10px;
      font-size:16px;
    }

    .list{
      margin:0;
      padding-left:18px;
      color:var(--muted);
      display:grid;
      gap:8px;
      font-size:14px;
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

    .cta-band h3{
      margin:0 0 6px;
      font-size:18px;
    }

    .cta-band p{
      margin:0;
      color:var(--muted);
      font-size:14px;
      max-width:70ch;
    }

    .cta-band .btn{ width: fit-content; }

    .faq{
      margin-top:18px;
      display:grid;
      gap:12px;
    }

    details{
      background:#fff;
      border:1px solid var(--border);
      border-radius: 12px;
      padding:12px 14px;
      min-width:0;
    }

    summary{
      cursor:pointer;
      font-weight:700;
      color:var(--primary);
      outline:none;
    }

    details p{
      margin:10px 0 0;
      color:var(--muted);
      font-size:14px;
    }

    .mini-nav{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:14px;
    }

    .pill{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:8px 12px;
      border:1px solid var(--border);
      border-radius:999px;
      text-decoration:none;
      font-weight:700;
      font-size:14px;
      color:var(--primary);
      background:#fff;
    }
    .pill:hover{
      border-color: rgba(10,125,178,0.55);
      color: var(--secondary);
    }

    /* Responsive */
    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .grid-3{ grid-template-columns: 1fr; }
      .two-col{ grid-template-columns: 1fr; }
      .cta-band{ flex-direction:column; align-items:flex-start; }
    }

    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>

  <!-- Schema.org -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Course",
    "name": "JEE (Mains) Coaching",
    "description": "Offline classroom coaching for JEE (Mains) preparation in Hansi with structured PCM learning, practice, and revision support.",
    "provider": {
  "@type": "EducationalOrganization",
  "name": "DEV CHEMISTRY",
  "url": "<?php echo SITE_URL; ?>",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Hansi",
    "addressRegion": "Haryana",
    "postalCode": "125033",
    "addressCountry": "IN"
  }
},
    "inLanguage": "en",
    "courseMode": "Offline",
    "educationalLevel": ["Class 11", "Class 12", "Dropper"],
    "url": "<?php echo htmlspecialchars($pageUrl); ?>"
  }
  </script>
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/../../includes/header.php'; ?>

  <main id="main-content">

    <!-- HERO -->
    <section class="page-hero" aria-label="JEE course introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>JEE (Mains) Coaching</h1>
            <p class="lead">
              This program is designed for students preparing for <strong>JEE (Mains)</strong> with a structured plan for
              <strong>Physics, Chemistry, and Mathematics</strong>. We focus on concept clarity, step-by-step problem solving,
              and consistent revision.
            </p>
            <p class="lead" style="font-size:15px; margin-top:0;">
              If you want to check batch timing, fee details, and the correct starting level, you can contact us for guidance.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire for JEE Batch</a>
              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Back to All Courses</a>
            </div>

            <div class="badge-row" aria-label="JEE course highlights">
              <span class="badge">Offline classroom</span>
              <span class="badge">PCM (Phy • Chem • Maths)</span>
              <span class="badge">Practice + Revision support</span>
              <span class="badge">Hansi (50 km radius)</span>
            </div>

            <div class="mini-nav" aria-label="Quick navigation">
              <a class="pill" href="#who">Who this is for</a>
              <a class="pill" href="#structure">How the course works</a>
              <a class="pill" href="#faqs">FAQs</a>
            </div>
          </div>

          <aside class="hero-card" aria-label="What parents want to know">
            <div>
              <h2>Parent-first clarity</h2>
              <p>
                The goal is not to rush chapters. The goal is to build accuracy and confidence through a disciplined routine.
              </p>
              <ul>
                <li>Clear weekly plan and topic sequence</li>
                <li>Regular practice + revision support</li>
                <li>Guidance for students who are behind</li>
                <li>Focused preparation for JEE (Mains)</li>
              </ul>
            </div>

            <div class="hero-mini-links">
              <a href="<?php echo BASE_URL; ?>/faculty/">Faculty</a>
              <a href="<?php echo BASE_URL; ?>/results/">Results</a>
              <a href="<?php echo BASE_URL; ?>/faqs/">FAQs</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <!-- WHO THIS IS FOR -->
    <section class="section" id="who" aria-label="Who this course is for">
      <div class="page-wrap">
        <h2 class="section-title">Who this course is for</h2>
        <p class="section-subtitle">
          This course is suitable for students who want a structured routine and steady improvement in JEE (Mains) performance.
        </p>

        <div class="grid-3" role="list">
          <article class="card" role="listitem">
            <h3>Class 11 students</h3>
            <p>Build strong fundamentals early, so Class 12 and final revision becomes easier.</p>
            <ul class="meta">
              <li>Start from basics where needed</li>
              <li>Develop problem-solving habit</li>
              <li>Consistency-focused learning</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Class 12 students</h3>
            <p>Balance Boards and JEE (Mains) with structured coverage and revision planning.</p>
            <ul class="meta">
              <li>Chapter-wise practice</li>
              <li>Revision support during exam phases</li>
              <li>Improvement through regular tests</li>
            </ul>
          </article>

          <article class="card" role="listitem">
            <h3>Droppers</h3>
            <p>Rebuild weak topics and improve accuracy with disciplined practice and strategy.</p>
            <ul class="meta">
              <li>Fix gaps in concepts</li>
              <li>Improve speed and accuracy</li>
              <li>Focused preparation timeline</li>
            </ul>
          </article>
        </div>

        <div class="cta-band" aria-label="Guidance CTA">
          <div>
            <h3>Not sure where the student should start?</h3>
            <p>
              Tell us the class, current syllabus level, and target attempt. We will suggest the correct batch and starting plan.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Get Guidance</a>
          </div>
        </div>
      </div>
    </section>

    <!-- HOW THE COURSE WORKS -->
    <section class="section soft" id="structure" aria-label="How the JEE course works">
      <div class="page-wrap">
        <h2 class="section-title">How the course works</h2>
        <p class="section-subtitle">
          Our focus is structured learning with regular practice and revision. The exact weekly schedule depends on batch level and time of year.
        </p>

        <div class="two-col">
          <div class="box">
            <h3>Teaching approach</h3>
            <ul class="list">
              <li>Concept clarity before speed</li>
              <li>Step-by-step problem solving</li>
              <li>Practice questions after every topic</li>
              <li>Doubt support during and after class</li>
            </ul>
          </div>

          <div class="box">
            <h3>Revision & practice</h3>
            <ul class="list">
              <li>Topic-wise revision planning</li>
              <li>Chapter-wise practice sets</li>
              <li>Regular test support (as per batch)</li>
              <li>Focus on accuracy and time management</li>
            </ul>
          </div>
        </div>

        <div class="two-col" style="margin-top:18px;">
          <div class="box">
            <h3>Subjects covered</h3>
            <ul class="list">
              <li><strong>Physics</strong> — concepts + application-based questions</li>
              <li><strong>Chemistry</strong> — theory + numerical practice</li>
              <li><strong>Mathematics</strong> — problem solving + speed building</li>
            </ul>
          </div>

          <div class="box">
            <h3>What to ask during enquiry</h3>
            <ul class="list">
              <li>Current batch timing and days</li>
              <li>Starting chapters / entry level</li>
              <li>Practice & test structure</li>
              <li>How progress is monitored</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQs -->
    <section class="section" id="faqs" aria-label="JEE course FAQs">
      <div class="page-wrap">
        <h2 class="section-title">FAQs (JEE Coaching)</h2>
        <p class="section-subtitle">
          Short answers to common questions. For detailed guidance, please contact us.
        </p>

        <div class="faq">
          <details>
            <summary>Is this course only for JEE (Mains) or also for Advanced?</summary>
            <p>
              This course is primarily structured for JEE (Mains). If a student later needs higher-level practice,
              we guide them based on their performance and requirement.
            </p>
          </details>

          <details>
            <summary>Can a student join mid-session?</summary>
            <p>
              Yes, depending on the batch progress. We recommend confirming the starting level so the student can adjust smoothly.
            </p>
          </details>

          <details>
            <summary>How do you help students who are weak in basics?</summary>
            <p>
              We start with concept clarity and step-by-step problem solving. Students improve steadily through regular practice and revision.
            </p>
          </details>

          <details>
            <summary>How do parents get updates?</summary>
            <p>
              Parents can connect with the institute for progress discussions. We keep communication clear and practical.
            </p>
          </details>
        </div>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Contact for JEE Admission</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/faqs/">General FAQs</a>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="section soft" aria-label="Final call to action">
      <div class="page-wrap">
        <h2 class="section-title">Admissions & batch availability</h2>
        <p class="section-subtitle">
          To confirm batch availability, fee structure, and schedule, please contact us.
          We will guide you with the next steps based on the student’s current level.
        </p>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Enquire Now</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">Explore Other Courses</a>
        </div>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>

  <script>
    // No heavy JS required for this page
  </script>
</body>
</html>
