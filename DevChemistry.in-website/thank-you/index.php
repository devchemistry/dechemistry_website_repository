<?php
// Thank You Page
// NOTE: header.php already includes config.php in our final setup.
// So we do NOT include config.php again here to avoid conflicts.
?>
<!DOCTYPE html>
<html lang="en">

<head>

<?php
$meta_title = "Thank You | DEV CHEMISTRY";
$meta_description = "Thank you for contacting DEV CHEMISTRY. Your enquiry has been received.";
$meta_robots = "noindex,nofollow";
?>

<?php include __DIR__ . '/../includes/head-common.php'; ?>

<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />


  <style>
    :root{
      --primary:#2E5367;
      --secondary:#0A7DB2;
      --text:#1f2937;
      --muted:#6b7280;
      --border:#e5e7eb;
      --shadow: 0 10px 25px rgba(0,0,0,0.06);
      --radius:14px;
    }

    *{ box-sizing:border-box; }

    body{
      margin:0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:#ffffff;
      color:var(--text);
      line-height:1.5;
      overflow-x:hidden;
    }

    main{
      padding: 60px 0;
    }

    .wrap{
      max-width: 900px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .card{
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 22px;
      background: #ffffff;
      box-shadow: var(--shadow);
    }

    h1{
      margin: 0 0 10px;
      font-size: 30px;
      line-height: 1.15;
    }

    p{
      margin: 0 0 12px;
      color: var(--muted);
      font-size: 15px;
    }

    .actions{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-top: 16px;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      text-decoration:none;
      padding: 12px 16px;
      border-radius: 10px;
      font-weight: 700;
      border: 1px solid transparent;
      cursor:pointer;
      transition: background 160ms ease, border-color 160ms ease, transform 120ms ease;
      white-space: nowrap;
    }

    .btn:active{ transform: translateY(1px); }

    .btn-primary{
      background: var(--primary);
      color:#fff;
    }
    .btn-primary:hover{
      background: var(--secondary);
    }

    .btn-outline{
      background:#fff;
      color: var(--primary);
      border-color: var(--border);
    }
    .btn-outline:hover{
      border-color: rgba(10,125,178,0.45);
      color: var(--secondary);
    }

    .note{
      margin-top: 14px;
      font-size: 13px;
      color: var(--muted);
    }

    @media (max-width:520px){
      h1{ font-size: 26px; }
      main{ padding: 44px 0; }
      .card{ padding: 18px; }
      .btn{ width: 100%; white-space: normal; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main>
    <div class="wrap">
      <div class="card">
        <h1>Thank you! ✅</h1>

<p><strong>Your enquiry has been successfully submitted.</strong></p>
<p>
Our team at <strong>DEV CHEMISTRY</strong> will contact you shortly to
confirm <strong>batch availability</strong>, <strong>fees</strong>,
and the <strong>next steps</strong>.
</p>


        <div class="actions">
          <a class="btn btn-primary"
   href="tel:+91-8427002404"
   data-track="thankyou_phone_click">
  Call Now
</a>
<a class="btn btn-outline"
   href="https://wa.me/918427002404"
   target="_blank"
   rel="noopener"
   data-track="thankyou_whatsapp_click">
  WhatsApp
</a>

          <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/">Back to Home</a>
        </div>

        <p class="note">
          If you submitted by mistake, you can submit again from the Contact page.
        </p>
      </div>
    </div>

    <section style="display:none;" aria-label="Enquiry confirmation">
  <p>
    This page confirms that an admission enquiry has been successfully
    submitted to DEV CHEMISTRY, an offline coaching institute in Hansi,
    Haryana, for JEE (Mains), NEET, and Board Classes 9–12.
  </p>
</section>

  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
