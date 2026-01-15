<?php
// ===============================
// Dev Chemistry Website Config
// ===============================

define("BASE_URL", "https://devchemistry.in");
define("SITE_URL", BASE_URL);

// Live (when you upload)
// define("BASE_URL", "https://www.devchemistry.in");

define("SITE_NAME", "DEV CHEMISTRY");
define("SITE_DOMAIN", "devchemistry.in");
define("SITE_URL", BASE_URL);


/* ✅ GTM: enabled for all environments */
define('GTM_CONTAINER_ID', 'GTM-K4JBNR56');


// ===============================
// Database Config (XAMPP)
// ===============================
define("DB_HOST", "127.0.0.1");
define("DB_NAME", "devchemistry_db");
define("DB_USER", "root");
define("DB_PASS", "");


// ===============================
// Tracking IDs (used later by header/footer)
// ===============================

// Google
define("GA_MEASUREMENT_ID", "G-7S30STTDZB");     // G-XXXXXXXXXX

// Microsoft Clarity
define("CLARITY_PROJECT_ID", "v19davenjy");

// Meta / Facebook
define("META_PIXEL_ID", "");

// LinkedIn
define("LINKEDIN_INSIGHT_ID", "");


// Security
define("APP_TIMEZONE", "Asia/Kolkata");
date_default_timezone_set(APP_TIMEZONE);
?>
