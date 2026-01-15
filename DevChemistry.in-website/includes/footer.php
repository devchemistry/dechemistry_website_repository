<?php
// ================= GLOBAL FOOTER (INDEPENDENT) =================

// Use global config (BASE_URL is currently a FULL URL in your config.php)
include_once __DIR__ . '/config.php';

// (Not strictly needed in footer, but kept consistent with header approach)
$BASE_PATH = parse_url(BASE_URL, PHP_URL_PATH);
$BASE_PATH = rtrim($BASE_PATH ?? '', '/');
if ($BASE_PATH === '') { $BASE_PATH = ''; }
?>

<footer class="site-footer" role="contentinfo">
  <div class="footer-container">

    <!-- COLUMN 1: Institute Identity -->
    <section class="footer-col footer-identity" aria-label="Institute Identity">
      <h2 class="footer-title"><?php echo SITE_NAME; ?></h2>
      <p class="footer-text">
        Academic coaching for JEE (Mains), NEET, and Board examinations (Classes 9–12) with focus on conceptual clarity and structured preparation.
      </p>
    </section>

    <!-- COLUMN 2: Quick Links -->
    <nav class="footer-col" aria-label="Quick Links">
      <h3 class="footer-heading">Quick Links</h3>
      <ul class="footer-links">
        <li><a href="<?php echo BASE_URL; ?>/">Home</a></li>
        <li><a href="<?php echo BASE_URL; ?>/courses/">Courses</a></li>
        <li><a href="<?php echo BASE_URL; ?>/about/">About Us</a></li>
        <li><a href="<?php echo BASE_URL; ?>/faqs/">FAQs</a></li>
        <li><a href="<?php echo BASE_URL; ?>/contact/">Contact</a></li>
        <li><a href="<?php echo BASE_URL; ?>/blog/">Blog</a></li>
      </ul>
    </nav>

    <!-- COLUMN 3: Courses Links -->
    <nav class="footer-col" aria-label="Courses Links">
      <h3 class="footer-heading">Courses</h3>
      <ul class="footer-links">
        <li><a href="<?php echo BASE_URL; ?>/courses/jee/">JEE Coaching</a></li>
        <li><a href="<?php echo BASE_URL; ?>/courses/neet/">NEET Coaching</a></li>
        <li><a href="<?php echo BASE_URL; ?>/courses/class-9-10/">Class 9–10</a></li>
        <li><a href="<?php echo BASE_URL; ?>/courses/class-11-12/">Class 11–12</a></li>
      </ul>
    </nav>

    <!-- COLUMN 4: Contact & Location -->
    <section class="footer-col" aria-label="Contact and Location">
      <h3 class="footer-heading">Contact & Location</h3>
      <ul class="footer-meta">
        <li>
  <a
    href="https://share.google/sU2cFtGV0MYw5UZIV"
    target="_blank"
    rel="noopener noreferrer"
    class="footer-map-link"
    data-map-location="Outside Umra Gate, Hansi"
  >
    Outside Umra Gate, Hansi, Haryana – 125033
  </a>
</li>

        <li>Phone: <a href="tel:+91-8427002404" class="footer-phone">+91-8427002404</a></li>
      </ul>
    </section>

  </div>

  <!-- FOOTER BOTTOM BAR -->
  <div class="footer-bottom">
    <div class="footer-bottom-container">
      <p class="footer-copy">
        © <span id="footerYear">2026</span> <?php echo SITE_NAME; ?>. All rights reserved.
      </p>
      <nav class="footer-legal" aria-label="Legal Links">
        <a href="<?php echo BASE_URL; ?>/privacy-policy/">Privacy Policy</a>
        <span class="footer-sep">|</span>
        <a href="<?php echo BASE_URL; ?>/terms/">Terms of Use</a>
      </nav>
    </div>
  </div>

  <style>


.footer-map-link {
  color: #ffffff;
  text-decoration: none;
  opacity: 0.95;
}

.footer-map-link:hover {
  color: #0A7DB2;
  opacity: 1;
  text-decoration: underline;
}

    /* ================= GLOBAL FOOTER STYLES ================= */
    .site-footer {
      background: #2E5367;
      color: #ffffff;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 44px 20px;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 26px;
    }

    .footer-title {
      margin: 0 0 10px;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.2px;
      color: #ffffff;
    }

    .footer-heading {
      margin: 0 0 10px;
      font-size: 15px;
      font-weight: 700;
      color: #ffffff;
    }

    .footer-text {
      margin: 0;
      font-size: 14px;
      line-height: 1.6;
      color: #ffffff;
      opacity: 0.95;
      max-width: 36ch;
    }

    .footer-links,
    .footer-meta {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      gap: 10px;
    }

    .footer-links a,
    .footer-legal a,
    .footer-phone {
      color: #ffffff;
      text-decoration: none;
      font-size: 14px;
      line-height: 1.4;
      opacity: 0.95;
      transition: color 160ms ease, opacity 160ms ease;
    }

    .footer-links a:hover,
    .footer-legal a:hover,
    .footer-phone:hover {
      color: #0A7DB2;
      opacity: 1;
    }

    .footer-meta li {
      font-size: 14px;
      line-height: 1.5;
      opacity: 0.95;
    }

    /* Bottom bar */
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.18);
      padding: 14px 0;
    }

    .footer-bottom-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: wrap;
    }

    .footer-copy {
      margin: 0;
      font-size: 13px;
      opacity: 0.95;
    }

    .footer-legal {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      opacity: 0.95;
    }

    .footer-sep {
      opacity: 0.55;
      user-select: none;
    }

    /* Responsive: 2 columns on tablets */
    @media (max-width: 900px) {
      .footer-container {
        grid-template-columns: repeat(2, 1fr);
        padding: 36px 20px;
      }

      .footer-text {
        max-width: 50ch;
      }
    }

    /* Responsive: 1 column on mobile */
    @media (max-width: 520px) {
      .footer-container {
        grid-template-columns: 1fr;
        padding: 32px 20px;
      }

      .footer-bottom-container {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>

  <script>
    // Auto-update footer year
    (function () {
      var yearEl = document.getElementById ? document.getElementById("footerYear") : null;
      if (yearEl) yearEl.textContent = new Date().getFullYear();
    })();
  </script>


<?php if (!empty(GTM_CONTAINER_ID)): ?>
<!-- Google Tag Manager (noscript) -->
<noscript>
  <iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo GTM_CONTAINER_ID; ?>"
          height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>

<?php if (!empty(CLARITY_PROJECT_ID)): ?>
<script>
(function(c,l,a,r,i,t,y){
  c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
  t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
  y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
})(window, document, "clarity", "script", "<?php echo CLARITY_PROJECT_ID; ?>");
</script>
<?php endif; ?>

<?php if (!empty(META_PIXEL_ID)): ?>
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?php echo META_PIXEL_ID; ?>');
fbq('track', 'PageView');
</script>
<noscript>
<img height="1" width="1" style="display:none"
     src="https://www.facebook.com/tr?id=<?php echo META_PIXEL_ID; ?>&ev=PageView&noscript=1"/>
</noscript>
<?php endif; ?>


<?php if (!empty(LINKEDIN_INSIGHT_ID)): ?>
<script type="text/javascript">
_linkedin_partner_id = "<?php echo LINKEDIN_INSIGHT_ID; ?>";
window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script>
<script type="text/javascript">
(function(l) {
  if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
  window.lintrk.q=[]}
  var s = document.getElementsByTagName("script")[0];
  var b = document.createElement("script");
  b.type = "text/javascript";b.async = true;
  b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
  s.parentNode.insertBefore(b, s);
})(window.lintrk);
</script>
<noscript>
<img height="1" width="1" style="display:none;" alt=""
     src="https://px.ads.linkedin.com/collect/?pid=<?php echo LINKEDIN_INSIGHT_ID; ?>&fmt=gif" />
</noscript>
<?php endif; ?>


<script>
document.addEventListener("click", function (e) {
  var link = e.target.closest('a[href^="tel:"]');
  if (!link) return;

  if (window.dataLayer) {
    dataLayer.push({
      event: "phone_click",
      phone_number: link.getAttribute("href")
    });
  }
});
</script>

<script>
document.addEventListener("click", function (e) {
  var mapLink = e.target.closest('a[data-map-location]');
  if (!mapLink) return;

  if (window.dataLayer) {
    dataLayer.push({
      event: "map_click",
      location: mapLink.getAttribute("data-map-location"),
      url: mapLink.getAttribute("href")
    });
  }
});
</script>


</footer>
