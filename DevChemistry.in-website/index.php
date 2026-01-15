<?php

  $pageUrl = rtrim((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'], '/') . '/';


  // ✅ Critical: project is inside a folder like /DevChemistry.in-website/
  $BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
  if ($BASE_URL === '') { $BASE_URL = ''; }
?>
<!DOCTYPE html>
<html lang="en">

<head>

<?php
$meta_title = "Offline Coaching in Hansi for JEE (Mains), NEET & Board Classes (9–12) | DEV CHEMISTRY";

$meta_description = "DEV CHEMISTRY is a classroom-based coaching institute in Hansi, Haryana, offering structured preparation for JEE (Mains), NEET, and Board exams for Classes 9–12.";

// Homepage canonical (do NOT reuse on inner pages)
$canonical_url = $pageUrl;
?>

<?php include __DIR__ . '/includes/head-common.php'; ?>


  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />


  
  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Page CSS (kept inside this file as requested) -->
  <style>

.visually-hidden {
  position: absolute;
  left: -9999px;
  width: 1px;
  height: 1px;
  overflow: hidden;
}

    /* --- Form validation error styles (same as contact page) --- */
.field-error{
  border-color: #dc2626 !important;
  box-shadow: 0 0 0 4px rgba(220,38,38,0.14) !important;
}

.error-text{
  margin-top:6px;
  font-size:13px;
  font-weight:600;
  color:#dc2626;
  display:none;
}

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

    /* ✅ Minimal fix: prevent horizontal overflow on mobile */
    body{
      margin:0;
      font-family:"Source Sans 3", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.55;
      overflow-x: hidden; /* ✅ prevents sideways scroll */
    }

    /* Page container */
    .page-wrap{
      max-width:1200px;
      margin:0 auto;
      padding:0 20px;
    }

    /* Generic section spacing */
    .section{
      padding:56px 0;
    }

    .section-title{
      margin:0 0 12px;
      font-size:28px;
      line-height:1.15;
      letter-spacing:-0.2px;
      color:var(--text);
    }

    .section-subtitle{
      margin:0;
      max-width:72ch;
      color:var(--muted);
      font-size:16px;
    }

    /* HERO */
    .hero{
      padding:54px 0 40px;
      background:
        radial-gradient(1200px 500px at 15% 10%, rgba(10,125,178,0.10), transparent 55%),
        radial-gradient(900px 450px at 85% 15%, rgba(46,83,103,0.12), transparent 60%),
        #ffffff;
      border-bottom:1px solid var(--border);
    }

    .hero-grid{
      display:grid;
      grid-template-columns: 1.25fr 0.75fr;
      gap:26px;
      align-items:stretch;
    }

    .hero h1{
      margin:0 0 12px;
      font-size:40px;
      line-height:1.08;
      letter-spacing:-0.6px;
      color:var(--text);
    }

    .hero p{
      margin:0 0 14px;
      color:var(--muted);
      max-width:70ch;
      font-size:17px;
    }

    .hero-badges{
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
      text-align: center;
    }

    .btn:active{ transform: translateY(1px); }

    .btn-primary{
      background:var(--primary);
      color:#fff;
      box-shadow: var(--shadow);
    }
    .btn-primary:hover{
      background:var(--secondary);
    }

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

    /* Right hero card */
    .hero-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: var(--shadow);
      height:100%;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      gap:14px;
      min-width: 0; /* ✅ prevents grid overflow */
    }

    .hero-card h2{
      margin:0;
      font-size:18px;
      color:var(--text);
    }

    .hero-card p{
      margin:0;
      font-size:14px;
      color:var(--muted);
    }

    .hero-card ul{
      margin:10px 0 0;
      padding-left:18px;
      color:var(--muted);
      font-size:14px;
      display:grid;
      gap:8px;
    }

    .mini-cta{
      margin-top:8px;
      display:flex;
      gap:10px;
      flex-wrap:wrap;
    }

    .mini-cta a{
      font-size:14px;
      text-decoration:none;
      color:var(--secondary);
      font-weight:700;
    }

    .mini-cta a:hover{
      text-decoration:underline;
    }

    /* Cards grid */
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
      min-width: 0; /* ✅ prevents overflow in grids */
    }

    .card:hover{
      transform: translateY(-2px);
      border-color: rgba(10,125,178,0.35);
      box-shadow: 0 12px 24px rgba(0,0,0,0.06);
    }

    .card h3{
      margin:0 0 8px;
      font-size:16px;
      color:var(--text);
    }

    .card p{
      margin:0 0 12px;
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

    /* Trust section */
    .trust{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
    }

    .trust-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:18px;
      margin-top:18px;
    }

    .trust-box{
      background:#fff;
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      min-width: 0; /* ✅ prevents overflow */
    }

    .trust-box h3{
      margin:0 0 10px;
      font-size:16px;
    }

    .trust-list{
      margin:0;
      padding-left:18px;
      color:var(--muted);
      display:grid;
      gap:8px;
      font-size:14px;
    }

    /* CTA band */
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
      min-width: 0;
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

    /* Simple enquiry box */
    .enquiry-box{
      background:#fff;
      border:1px solid var(--border);
      border-radius: var(--radius);
      padding:18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
      min-width: 0; /* ✅ prevents overflow */
    }

    .enquiry-box h2{
      margin:0 0 10px;
      font-size:18px;
    }

    .enquiry-box .note{
      margin:0 0 14px;
      color:var(--muted);
      font-size:14px;
    }

    .quick-form{
      display:grid;
      gap:10px;
      margin-top:10px;
    }

    .field{
      display:grid;
      gap:6px;
    }

    label{
      font-size:13px;
      font-weight:700;
      color:var(--text);
    }

    input, select, textarea{
      width:100%;
      padding:11px 12px;
      border-radius:10px;
      border:1px solid var(--border);
      font:inherit;
      font-size:14px;
      outline:none;
      background:#fff;
      max-width: 100%; /* ✅ prevents overflow */
    }

    input:focus, select:focus, textarea:focus{
      border-color: rgba(10,125,178,0.55);
      box-shadow: 0 0 0 4px rgba(10,125,178,0.10);
    }

    textarea{ min-height:90px; resize:vertical; }

    .form-row{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:10px;
    }

    .fineprint{
      margin:10px 0 0;
      font-size:12px;
      color:var(--muted);
    }

    /* Accessibility helper */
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

    /* Responsive */
    @media (max-width: 980px){
      .hero-grid{ grid-template-columns: 1fr; }
      .grid{ grid-template-columns: repeat(2, 1fr); }
      .cta-band{ flex-direction:column; align-items:flex-start; }
    }

    @media (max-width: 560px){
      .hero h1{ font-size:32px; }
      .grid{ grid-template-columns: 1fr; }
      .form-row{ grid-template-columns: 1fr; }
      .section{ padding:46px 0; }
    }

    /* ✅ Minimal fix: enquiry section layout must stack on mobile */
    @media (max-width: 980px){
      .enquiry-section-grid{
        grid-template-columns: 1fr !important;
      }
    }

    /* ✅ Minimal fix: the 2 cards near enquiry should become 1 column on mobile */
    @media (max-width: 560px){
      .enquiry-mini-grid{
        grid-template-columns: 1fr !important;
      }
    }
  </style>

  <!-- Schema: LocalBusiness -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "DEV CHEMISTRY",
    "url": "<?php echo htmlspecialchars($pageUrl); ?>",
    "image": "<?php echo htmlspecialchars($pageUrl); ?>assets/images/logo.png",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Hansi",
      "addressRegion": "Haryana",
      "postalCode": "125033",
      "addressCountry": "IN"
    },
    "areaServed": ["Hansi","Hisar","Jind","Bhiwani"],
    "description": "Offline classroom coaching for JEE (Mains), NEET, and Board examinations (Classes 9–12) with focus on conceptual clarity and structured preparation."
  }
  </script>
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main-content">

    <!-- HERO -->
    <section class="hero" aria-label="Homepage introduction">
      <div class="page-wrap">
        <div class="hero-grid">

          <div>
            <h1>Offline Coaching in Hansi for JEE (Mains), NEET & Board Classes (9–12)
            </h1>
            
            <p>
              At <strong>DEV CHEMISTRY</strong>, we teach Physics, Chemistry, Mathematics, and Biology for Classes 9–12.
              Our classroom approach focuses on concept clarity, consistent practice, and a structured plan so students can improve step by step.
            </p>
            <p>
              If you are a parent looking for a stable and disciplined learning environment, you can start with a short enquiry.
            </p>

            <div class="hero-actions">
              <a class="btn btn-primary" href="<?php echo $BASE_URL; ?>/contact/">Enquire for Admission</a>
              <a class="btn btn-outline" href="<?php echo $BASE_URL; ?>/courses/">Explore Courses by Class</a>
            </div>

            <div class="hero-badges" aria-label="Institute highlights">
              <span class="badge">Offline classroom coaching</span>
              <span class="badge">Batch size ~30</span>
              <span class="badge">Serving students from Hansi, Hisar, Jind & Bhiwani</span>
              <span class="badge">JEE (Mains) • NEET • Boards</span>
            </div>
          </div>

          <aside class="hero-card" aria-label="Quick guidance for parents">
            <div>
              <h2>Before you decide</h2>
              <p>
                A good coaching decision is about clarity, routine, and follow-up — not just speed.
              </p>
              <ul>
                <li>Clear weekly plan + topic coverage</li>
                <li>Regular practice + test preparation</li>
                <li>Parent communication for progress</li>
                <li>Support for students who are behind</li>
              </ul>
            </div>
            <div class="mini-cta">
              <a href="<?php echo $BASE_URL; ?>/faqs/">Read FAQs</a>
              <a href="<?php echo $BASE_URL; ?>/results/">View Results</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <!-- PROGRAMS -->
    <section class="section" aria-label="Programs overview">
      <div class="page-wrap">
        <h2 class="section-title">Programs</h2>
        <p class="section-subtitle">
          Choose the right track based on your class and exam goal. Each program follows a structured plan with concept-building and practice.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>JEE (Mains)</h3>
            <p>PCM-focused practice with exam-oriented problem solving and revision planning.</p>
            <a href="<?php echo $BASE_URL; ?>/courses/jee/">JEE (Mains) coaching in Hansi →</a>

          </article>

          <article class="card" role="listitem">
            <h3>NEET</h3>
            <p>PCB-focused learning with strong NCERT alignment and structured test practice.</p>
            <a href="<?php echo $BASE_URL; ?>/courses/neet/">NEET coaching in Hansi →</a>
          </article>

          <article class="card" role="listitem">
            <h3>Class 9–10</h3>
            <p>Foundation building in Maths & Science to improve school performance and confidence.</p>
            <a href="<?php echo $BASE_URL; ?>/courses/class-9-10/">Class 9–10 Maths & Science coaching →</a>
          </article>

          <article class="card" role="listitem">
            <h3>Class 11–12</h3>
            <p>Board-focused preparation with competitive alignment where needed.</p>
            <a href="<?php echo $BASE_URL; ?>/courses/class-11-12/">Class 11–12 Board exam coaching →</a>
          </article>
        </div>

        <div class="cta-band" aria-label="Programs call to action">
          <div>
            <h3>Not sure which course is right?</h3>
            <p>
              Share the student’s class and target exam. We will guide you to the most suitable starting point.
            </p>
          </div>
          <div>
            <a class="btn btn-primary" href="<?php echo $BASE_URL; ?>/contact/">Get Guidance</a>
          </div>
        </div>
      </div>
    </section>

    <!-- TRUST / PROCESS -->
    <section class="section trust" aria-label="Teaching approach and trust building">
      <div class="page-wrap">
        <h2 class="section-title">What parents usually want clarity on</h2>
        <p class="section-subtitle">
          We keep the process simple and transparent so parents know what is happening week by week.
        </p>

        <div class="trust-grid">
          <div class="trust-box">
            <h3>Teaching structure</h3>
            <ul class="trust-list">
              <li>Topic-wise teaching with concept clarity</li>
              <li>Regular practice questions and doubt handling</li>
              <li>Revision planning during exam phases</li>
              <li>Consistent classroom discipline</li>
            </ul>
          </div>

          <div class="trust-box">
            <h3>Progress support</h3>
            <ul class="trust-list">
              <li>Guidance for students who are behind</li>
              <li>Test preparation and feedback loop</li>
              <li>Parent communication when needed</li>
              <li>Clear next steps for improvement</li>
            </ul>
          </div>
        </div>

        <p style="margin-top:16px; color: var(--muted);">
          For detailed answers, visit <a href="<?php echo $BASE_URL; ?>/faqs/" style="color: var(--secondary); font-weight:700; text-decoration:none;">FAQs</a>.
        </p>
      </div>
    </section>

    <!-- QUICK ENQUIRY (conversion) -->
    <section class="section" aria-label="Quick enquiry form">
      <div class="page-wrap">

        <!-- ✅ Minimal change: add class so mobile stacking can be controlled safely -->
        <div class="enquiry-section-grid" style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap:18px; align-items:start;">

          <div>
            <h2 class="section-title">Start with a short enquiry</h2>
            <p class="section-subtitle">
              If you want to check batch availability, fees structure, or timetable, send a short enquiry.
              We will respond with the next steps.
            </p>

            <!-- ✅ Minimal change: add class so this becomes 1 column on small mobile -->
            <div class="enquiry-mini-grid grid" style="grid-template-columns: 1fr 1fr; margin-top:18px;">
              <div class="card">
                <h3>Location</h3>
                <p>Hansi, Haryana – 125033 (offline classroom coaching)</p>
                <a href="<?php echo $BASE_URL; ?>/contact/">View Contact Details →</a>
              </div>
              <div class="card">
  <h3>Give Us a Call or Reach Out to us on Whatsapp</h3>
  <p>Quick support for admissions & queries.</p>

  <div class="btn-row" style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
    <a href="tel:+918427002404" class="btn">📞 Call Now</a>

    <a href="https://wa.me/918427002404" target="_blank" class="btn">
      💬 WhatsApp
    </a>
  </div>

  <div style="margin-top:12px;">
  </div>
</div>

            </div>
          </div>

          <aside class="enquiry-box">
            <h2>Quick Enquiry</h2>
            <p class="note">This form is for basic enquiry. We will contact you on the phone number provided.</p>

            <form class="quick-form" method="POST" action="<?php echo $BASE_URL; ?>/api/enquiry-submit.php">
              <!-- Honeypot -->
              <input type="text" name="website" autocomplete="off" tabindex="-1" style="display:none;" />

              <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" placeholder="Parent / Student name" required />
              </div>

              <div class="form-row">
              <div class="field">
              <label for="phone">Phone</label>
               <input
                id="phone"
                name="phone"
                type="tel"
               placeholder="10-digit mobile number"
                required
               inputmode="numeric"
               maxlength="10"
                pattern="[0-9]{10}"
               title="Please enter a 10-digit mobile number"
               />
                <div id="phoneError" class="error-text">Please enter exactly 10 digits.</div>
                </div>


                <div class="field">
                  <label for="course">Interested In</label>
                  <select id="course" name="course" required>
                    <option value="" selected disabled>Select</option>
                    <option value="JEE (Mains)">JEE (Mains)</option>
                    <option value="NEET">NEET</option>
                    <option value="Class 9–10">Class 9–10</option>
                    <option value="Class 11–12">Class 11–12</option>
                  </select>
                </div>
              </div>

              <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" required placeholder="Example: Fees structure and batch timings for Class 11"></textarea>
                </div>

              <input type="hidden" name="redirect" value="<?php echo $BASE_URL; ?>/thank-you/" />

              <button class="btn btn-primary" type="submit">Submit Enquiry</button>

              <p class="fineprint">
                By submitting, you agree to be contacted by DEV CHEMISTRY for admission-related communication.
              </p>
            </form>
          </aside>

        </div>
      </div>
    </section>

    <!-- INTERNAL LINKS (LLM + SEO pickup) -->
    <section class="section" aria-label="Explore more pages">
      <div class="page-wrap">
        <h2 class="section-title">Explore more</h2>
        <p class="section-subtitle">
          Useful pages for parents and students to understand the institute and preparation approach.
        </p>

        <div class="grid" role="list">
          <article class="card" role="listitem">
            <h3>About</h3>
            <p>How the institute works, classroom environment, and approach.</p>
            <a href="<?php echo $BASE_URL; ?>/about/">About DEV CHEMISTRY →</a>
          </article>

          <article class="card" role="listitem">
            <h3>FAQs</h3>
            <p>Answers to common parent questions: schedule, tests, and support.</p>
            <a href="<?php echo $BASE_URL; ?>/faqs/">Read FAQs →</a>
          </article>

          <article class="card" role="listitem">
            <h3>Resources</h3>
            <p>Useful study materials and academic guidance (evergreen).</p>
            <a href="<?php echo $BASE_URL; ?>/resources/">View Resources →</a>
          </article>

          <article class="card" role="listitem">
            <h3>Blog</h3>
            <p>Academic posts that answer one question at a time.</p>
            <a href="<?php echo $BASE_URL; ?>/blog/">Read Blog →</a>
          </article>
        </div>
      </div>
    </section>

<section aria-label="Institute summary" class="visually-hidden">
  <p>
    <strong>DEV CHEMISTRY</strong> is an offline coaching institute based in Hansi, Haryana,
    focused on classroom teaching for students of Classes 9–12 preparing for
    Board exams, JEE (Mains), and NEET. We do not offer online or distance programs.
  </p>
</section>

  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- Page JS (kept minimal and safe) -->
  <script>
    // Simple homepage helper: focus name field if URL contains ?enquire=1
    (function () {
      try {
        var params = new URLSearchParams(window.location.search);
        if (params.get("enquire") === "1") {
          var nameInput = document.getElementById("name");
          if (nameInput) nameInput.focus();
        }
      } catch (e) {}
    })();
  </script>


<script>
  (function () {
    const form = document.querySelector('form[action*="enquiry-submit.php"]');
    const phoneInput = document.getElementById("phone");
    const phoneError = document.getElementById("phoneError");

    if (!form || !phoneInput || !phoneError) return;

    function validatePhone() {
      const digits = phoneInput.value.replace(/\D/g, "");

      if (digits.length !== 10) {
        phoneInput.classList.add("field-error");
        phoneError.style.display = "block";
        return false;
      }

      phoneInput.classList.remove("field-error");
      phoneError.style.display = "none";
      return true;
    }

    phoneInput.addEventListener("input", () => {
      phoneInput.value = phoneInput.value.replace(/\D/g, "").slice(0, 10);
      validatePhone();
    });

    form.addEventListener("submit", function (e) {
      if (!validatePhone()) {
        e.preventDefault();
        phoneInput.focus();
      }
    });
  })();
</script>

</body>
</html>
