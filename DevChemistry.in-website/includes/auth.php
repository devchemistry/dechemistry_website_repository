<?php

// ===============================
// Admin Credentials (Phase 1 only)
// ===============================
define("ADMIN_USERNAME", "admin");
define("ADMIN_PASSWORD", "admin123"); // plain for now (Phase 1)

// ===============================
// Admin Authentication
// ===============================

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


function admin_logged_in(): bool {
  return !empty($_SESSION["admin_logged_in"]);
}

function admin_login($username, $password): bool {
  if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
    $_SESSION["admin_logged_in"] = true;
    $_SESSION["admin_username"] = $username;
    return true;
  }
  return false;
}

function admin_logout(): void {
  $_SESSION = [];
  if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
  }
}

function require_admin(): void {
  if (!admin_logged_in()) {
    redirect(BASE_URL . "/dc-admin/login.php");
  }
}
