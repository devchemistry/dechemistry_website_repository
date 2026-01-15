<?php

  include __DIR__ . '/../includes/config.php';
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/courses/";

?>
<?php
$meta_title = "Courses | DEV CHEMISTRY (Hansi)";
$meta_description = "Explore offline classroom coaching courses at DEV CHEMISTRY in Hansi for JEE (Mains), NEET, and Board exams (Classes 9–12). Clear structure, disciplined preparation, and parent-first guidance.";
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
      white-space: normal;
      text-align:center;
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
      max-width:78ch;
      color:var(--muted);
      font-size:16px;
    }

    .grid{
      display:grid;
      grid-template-columns: repeat(4, 1fr);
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

    .card .meta{
      margin:0 0 14px;
      padding:0;
      list-style:none;
      display:grid;
      gap:8px;
      color:var(--muted);
      font-size:14px;
    }

    .card a{
      color:var(--secondary);
      text-decoration:none;
      font-weight:700;
      font-size:14px;
    }
    .card a:hover{ text-decoration:underline; }

    .soft{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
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

    .helper-grid{
      display:grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap:16px;
      margin-top:20px;
    }

    .helper{
      background:#fff;
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      min-width:0;
    }

    .helper h3{
      margin:0 0 8px;
      font-size:16px;
    }

    .helper p{
      margin:0;
      color:var(--muted);
      font-size:14px;
    }

    .helper a{
      display:inline-block;
      margin-top:10px;
      color:var(--secondary);
      text-decoration:none;
      font-weight:700;
      font-size:14px;
    }
    .helper a:hover{ text-decoration:underline; }

    /* Responsive */
    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .grid{ grid-template-columns: repeat(2, 1fr); }
      .compare-grid{ grid-template-columns: 1fr; }
      .helper-grid{ grid-template-columns: 1fr; }
      .cta-band{ flex-direction:column; align-items:flex-start; }
    }

    @media (max-width: 560px){
      h1{ font-size:32px; }
      .grid{ grid-template-columns: 1fr; }
      .section{ padding:46px 0; }
    }
  </style>

  <!-- Schema.org -->
   <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "@id": "<?php echo SITE_URL; ?>/courses/#collection",
  "name": "Courses at DEV CHEMISTRY",
  "url": "<?php echo htmlspecialchars($pageUrl); ?>",
  "isPartOf": {
    "@type": "EducationalOrganization",
    "@id": "<?php echo SITE_URL; ?>/#organization"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "item": {
          "@type": "Course",
          "name": "JEE (Mains) Coaching",
          "url": "<?php echo SITE_URL; ?>/courses/jee/"
        }
      },
      {
        "@type": "ListItem",
        "position": 2,
        "item": {
          "@type": "Course",
          "name": "NEET Coaching",
          "url": "<?php echo SITE_URL; ?>/courses/neet/"
        }
      },
      {
        "@type": "ListItem",
        "position": 3,
        "item": {
          "@type": "Course",
          "name": "Class 9–10 Foundation",
          "url": "<?php echo SITE_URL; ?>/courses/class-9-10/"
        }
      },
      {
        "@type": "ListItem",
        "position": 4,
        "item": {
          "@type": "Course",
          "name": "Class 11–12 Board Preparation",
          "url": "<?php echo SITE_URL; ?>/courses/class-11-12/"
        }
      }
    ]
  }
}
</script>

</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <!-- HERO -->
    <section class="page-hero" aria-label="Courses page introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>Courses</h1>
            <p class="lead">
              Our offline classroom courses are designed for students preparing for <strong>JEE (Mains)</strong>, <strong>NEET</strong>,
              and <strong>Board examinations (Classes 9–12)</strong>. Each program follows a clear plan with concept-building, practice, and revision.
            </p>
            <p class="lead" style="font-size:15px; margin-top:0;">
              If you want to confirm batch availability and the right starting level, you can begin with a short enquiry.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary"
   href="<?php echo BASE_URL; ?>/contact/"
   data-track="courses_hero_enquiry">
  Check Admission & Batches
</a>

              <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/faqs/">Read FAQs</a>
            </div>

            <div class="badge-row" aria-label="Course highlights">
              <span class="badge">Offline classroom coaching</span>
              <span class="badge">Classes 9–12</span>
              <span class="badge">JEE (Mains) • NEET • Boards</span>
              <span class="badge">Hansi • Hisar • Jind • Bhiwani</span>
            </div>
          </div>

          <aside class="hero-card" aria-label="Course selection guidance">
            <div>
              <h2>How to choose the right course</h2>
              <p>
                Most parents want 3 things: clarity of plan, disciplined routine, and measurable progress.
              </p>
              <ul>
                <li>Choose by class level first (9–10 vs 11–12)</li>
                <li>Then choose exam focus (Boards vs JEE/NEET)</li>
                <li>Start with basics if the foundation is weak</li>
                <li>Ask for the weekly structure and test plan</li>
              </ul>
            </div>

            <div class="hero-mini-links">
              <a href="<?php echo BASE_URL; ?>/faculty/">Faculty</a>
              <a href="<?php echo BASE_URL; ?>/results/">Results</a>
              <a href="<?php echo BASE_URL; ?>/contact/">Contact</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <!-- COURSE CARDS -->
    <section class="section" aria-label="Course options">
      <div class="page-wrap">
        <h2 class="section-title">Choose a program</h2>
        <p class="section-subtitle">
          Select the course that matches the student’s class and goal. Each program includes structured teaching, practice work, and revision support.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>JEE (Mains) Coaching</h3>
            <p>For students preparing for engineering entrance exams with strong problem-solving focus.</p>
            <ul class="meta">
              <li>• PCM (Physics, Chemistry, Maths)</li>
              <li>• Topic-wise practice + revision planning</li>
              <li>• Suitable for Class 11–12 and droppers</li>
            </ul>
            <a href="<?php echo BASE_URL; ?>/courses/jee/"
   data-track="course_card_jee">
  View JEE Coaching →
</a>
          </article>

          <article class="card" role="listitem">
            <h3>NEET Coaching</h3>
            <p>For students preparing for medical entrance exams with concept-first learning.</p>
            <ul class="meta">
              <li>• PCB (Physics, Chemistry, Biology)</li>
              <li>• NCERT-aligned learning + practice</li>
              <li>• Suitable for Class 11–12 and droppers</li>
            </ul>
            <a href="<?php echo BASE_URL; ?>/courses/neet/"
   data-track="course_card_neet">
  View NEET Coaching →
</a>
          </article>

          <article class="card" role="listitem">
            <h3>Class 9–10 (Foundation)</h3>
            <p>For students who want stronger basics in Science and Maths with disciplined study habits.</p>
            <ul class="meta">
              <li>• Maths + Science foundation</li>
              <li>• Step-by-step concept clarity</li>
              <li>• Ideal for confidence building</li>
            </ul>
            <a href="<?php echo BASE_URL; ?>/courses/class-9-10/"
   data-track="course_card_class_9_10">
  View Class 9–10 →
</a>
          </article>

          <article class="card" role="listitem">
            <h3>Class 11–12 (Boards + Prep)</h3>
            <p>For students preparing for Boards with competitive alignment where required.</p>
            <ul class="meta">
              <li>• Board-focused teaching</li>
              <li>• Practice + revision scheduling</li>
              <li>• Helps maintain consistency</li>
            </ul>
<a href="<?php echo BASE_URL; ?>/courses/class-11-12/"
   data-track="course_card_class_11_12">
  View Class 11–12 →
</a>
          </article>
        </div>

        <div class="cta-band" aria-label="Course enquiry CTA">
          <div>
            <h3>Need help deciding?</h3>
            <p>
              Share the student’s class and target exam. We will guide you to the correct course and starting level.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Get Course Guidance</a>
          </div>
        </div>
      </div>
    </section>

    <!-- PARENT FIRST CLARITY -->
    <section class="section soft" aria-label="What parents can expect">
      <div class="page-wrap">
        <h2 class="section-title">What parents can expect</h2>
        <p class="section-subtitle">
          A calm and structured environment helps students improve steadily. We focus on consistency and clarity.
        </p>

        <div class="compare-grid">
          <div class="box">
            <h3>Classroom structure</h3>
            <ul class="list">
              <li>Topic-wise teaching with clear explanation</li>
              <li>Regular practice and doubt support</li>
              <li>Revision planning during exam phases</li>
              <li>Disciplined study routine</li>
            </ul>
          </div>

          <div class="box">
            <h3>Progress support</h3>
            <ul class="list">
              <li>Guidance for students who are behind</li>
              <li>Practice-based improvement approach</li>
              <li>Clear feedback and next steps</li>
              <li>Parent communication when needed</li>
            </ul>
          </div>
        </div>

        <div class="helper-grid" aria-label="Helpful pages">
          <div class="helper">
            <h3>FAQs</h3>
            <p>Common questions about batches, schedule, and how we support students.</p>
            <a href="<?php echo BASE_URL; ?>/faqs/">Read FAQs →</a>
          </div>

          <div class="helper">
            <h3>Faculty</h3>
            <p>Know more about subject teaching and classroom approach.</p>
            <a href="<?php echo BASE_URL; ?>/faculty/">Meet Faculty →</a>
          </div>

          <div class="helper">
            <h3>Results</h3>
            <p>Achievements shared responsibly, without exaggeration.</p>
            <a href="<?php echo BASE_URL; ?>/results/">View Results →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="section" aria-label="Final call to action">
      <div class="page-wrap">
        <h2 class="section-title">Admissions & batch availability</h2>
        <p class="section-subtitle">
          To check current batch availability, fee structure, and timetable, please contact us.
          We will guide you with the next steps.
        </p>

        <div class="hero-actions" style="margin-top:18px;">
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/contact/">Contact for Admission</a>
          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/about/">About the Institute</a>
        </div>
      </div>
    </section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script>
    // (No heavy JS needed for this page)
  </script>
</body>
</html>
