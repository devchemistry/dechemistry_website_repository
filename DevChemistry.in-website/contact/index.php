<?php
  include __DIR__ . '/../includes/config.php';

  $siteName = "DEV CHEMISTRY";
  $siteUrl  = SITE_URL;
  $pageUrl  = $siteUrl . "/contact/";

$meta_title = "Contact & Admission Enquiry | DEV CHEMISTRY (Hansi)";

$meta_description = "Contact DEV CHEMISTRY in Hansi for admission enquiry. Call or WhatsApp to check batch availability, fees, and course guidance for JEE, NEET, and Board Classes 9–12.";

$canonical_url = $pageUrl;
?>


<!DOCTYPE html>
<html lang="en">
<head>

<?php include __DIR__ . '/../includes/head-common.php'; ?>

<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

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



    .visually-hidden{
  position:absolute;
  left:-9999px;
  width:1px;
  height:1px;
  overflow:hidden;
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
      max-width:80ch;
      font-size:17px;
    }

    .grid{
      display:grid;
      grid-template-columns: 1.05fr 0.95fr;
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

    .card h2{
      margin:0 0 10px;
      font-size:18px;
    }
    .card p{
      margin:0 0 12px;
      color:var(--muted);
      font-size:14px;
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

    .meta{
      list-style:none;
      margin:0;
      padding:0;
      display:grid;
      gap:10px;
      color:var(--muted);
      font-size:14px;
    }

    .meta strong{ color:var(--text); }

    form{
      display:grid;
      gap:12px;
      margin-top:10px;
    }

    label{
      font-weight:700;
      font-size:14px;
      color:var(--text);
      display:block;
      margin-bottom:6px;
    }

    input, select, textarea{
      width:100%;
      padding:12px 12px;
      border:1px solid var(--border);
      border-radius:10px;
      font-size:14px;
      font-family:inherit;
      outline:none;
      background:#fff;
    }

    input:focus, select:focus, textarea:focus{
      border-color: rgba(10,125,178,0.55);
      box-shadow: 0 0 0 4px rgba(10,125,178,0.12);
    }

    /* --- Form validation error styles --- */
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

    textarea{ min-height:110px; resize:vertical; }

    .small{
      margin:0;
      color:var(--muted);
      font-size:13px;
      line-height:1.5;
    }

    .soft{
      background: var(--soft);
      border-top:1px solid var(--border);
      border-bottom:1px solid var(--border);
    }

    .trust{
      display:grid;
      gap:10px;
      margin-top:10px;
      color:var(--muted);
      font-size:14px;
    }

    @media (max-width: 980px){
      .grid{ grid-template-columns: 1fr; }
    }
    @media (max-width: 560px){
      h1{ font-size:32px; }
      .section{ padding:46px 0; }
    }
  </style>

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "EducationalOrganization",
      "name": "DEV CHEMISTRY",
      "url": "<?php echo htmlspecialchars($pageUrl); ?>",
      "logo": "<?php echo SITE_URL . "/assets/images/logo.png"; ?>"
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Outside Umra Gate",
        "addressLocality": "Hansi",
        "addressRegion": "Haryana",
        "postalCode": "125033",
        "addressCountry": "IN"
      },
      "areaServed": ["Hansi","Hisar","Jind","Bhiwani"],
      "educationalCredentialAwarded": "JEE (Mains), NEET, Board Exams (Classes 9–12)",
      "sameAs": [
        "https://www.google.com/maps?q=Dev+Chemistry+Hansi",
        "https://wa.me/918427002404"
      ]
    },
    {
      "@type": "LocalBusiness",
      "name": "DEV CHEMISTRY",
      "telephone": "+91-8427002404",
      "priceRange": "$$",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Outside Umra Gate",
        "addressLocality": "Hansi",
        "addressRegion": "Haryana",
        "postalCode": "125033",
        "addressCountry": "IN"
      }
    }
  ]
}
</script>

</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main id="main-content">

    <section class="page-hero" aria-label="Contact and enquiry">
      <div class="page-wrap">
        <h1>Contact & Admission Enquiry</h1>
        <p class="lead">
          If you want to confirm <strong>batch availability</strong>, <strong>fees</strong>, and the <strong>right course</strong> for your child,
          this is the fastest way.
        </p>

        <div class="grid">

          <!-- LEFT: FAST ACTION -->
          <div class="card" aria-label="Quick contact options">
            <h2>Fastest option (Recommended)</h2>
            <p>
              Call or WhatsApp and share the student’s <strong>class</strong> + <strong>target exam</strong>.
              We will guide the correct batch and starting level.
            </p>

            <ul class="meta">
              <li>
  <strong>Location:</strong>
  <a href="https://share.google/sU2cFtGV0MYw5UZIV"
     target="_blank"
     rel="noopener"
     style="color:var(--secondary); font-weight:700; text-decoration:none;"
     data-track="map_click">
    Outside Umra Gate, Hansi, Haryana – 125033
  </a>
</li>

              <li><strong>Mode:</strong> Offline classroom coaching</li>
              <li><strong>Coverage:</strong> Hansi • Hisar • Jind • Bhiwani</li>
              <li><strong>Phone:</strong> <a href="tel:+91-8427002404" style="color:var(--secondary); font-weight:700; text-decoration:none;">+91-8427002404</a></li>
            </ul>

            <div class="actions">
            <a class="btn btn-primary" href="tel:+91-8427002404"
            data-track="phone_click">
            Call Now
            </a>

            <a class="btn btn-outline"
           href="https://wa.me/918427002404"
           target="_blank"
            rel="noopener"
            data-track="whatsapp_click">
            WhatsApp
            </a>

             
            </div>

            <div class="trust">
              <div>✅ Clear course guidance</div>
              <div>✅ Honest and parent-first communication</div>
              <div>✅ No pressure, only clarity</div>
            </div>
          </div>

          <!-- RIGHT: FORM -->
          <div class="card" aria-label="Enquiry form">
            <h2>Or submit a short enquiry</h2>
            <p class="small">
              Fill this form in 30 seconds. We will respond with batch details and next steps.
            </p>
            <form method="POST"
              action="<?php echo BASE_URL; ?>/api/enquiry-submit.php"
              data-track="contact_form_submit">
           
              <!-- Honeypot (spam protection) -->
              <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off" />

              <div>
                <label for="name">Parent / Student Name</label>
                <input id="name" name="name" type="text" placeholder="Enter full name" required />
              </div>

              <div>
                <label for="phone">Mobile Number</label>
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

              <div>
                <label for="course">Course Interest</label>
                <select id="course" name="course" required>
                  <option value="" selected disabled>Select one</option>
                  <option value="JEE">JEE (Mains)</option>
                  <option value="NEET">NEET</option>
                  <option value="Class 9-10">Class 9–10 Foundation</option>
                  <option value="Class 11-12">Class 11–12 Boards</option>
                </select>
              </div>

              <div>
                <label for="message">What do you need help with?</label>
                <textarea id="message" name="message" placeholder="Example: Class 11, NEET target, basics are weak, need guidance." required></textarea>
              </div>

              <div class="actions">
                <button class="btn btn-primary" type="submit">Submit Enquiry</button>
                <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/courses/">View Courses</a>
              </div>

              <p class="small">
                After submission, you will be redirected to the Thank You page.
              </p>
            </form>
          </div>

        </div>
      </div>
    </section>

    <section class="section soft" aria-label="Parent reassurance">
      <div class="page-wrap">
        <h2 style="margin:0 0 10px; font-size:28px;">If you are unsure, start simple</h2>
        <p style="margin:0; color:var(--muted); max-width:85ch;">
          Just tell us the student’s class and current situation. We will guide you clearly.
          No hype, no confusion—only the next correct step.
        </p>
      </div>
    </section>



    <section class="visually-hidden" aria-label="Contact summary for assistants">
  <p>
    DEV CHEMISTRY is an offline coaching institute in Hansi, Haryana.
    Parents can contact the institute via phone or WhatsApp for admission
    enquiries related to JEE (Mains), NEET, and Board preparation for
    Classes 9 to 12.
  </p>
</section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>



  <script>
  const form = document.querySelector('form[action*="enquiry-submit.php"]');
  const phoneInput = document.getElementById("phone");
  const phoneError = document.getElementById("phoneError");

  function validatePhone() {
    const digits = phoneInput.value.replace(/\D/g, ""); // remove spaces, +91, etc.

    if (digits.length !== 10) {
      phoneInput.classList.add("field-error");
      phoneError.style.display = "block";
      return false;
    }

    phoneInput.classList.remove("field-error");
    phoneError.style.display = "none";
    return true;
  }

  // Validate while typing
  phoneInput.addEventListener("input", () => {
    // keep only digits in the input (optional but useful)
    phoneInput.value = phoneInput.value.replace(/\D/g, "").slice(0, 10);
    validatePhone();
  });

  // Validate on submit
  form.addEventListener("submit", function (e) {
    if (!validatePhone()) {
      e.preventDefault();
      phoneInput.focus();
    }
  });
</script>

</body>
</html>
