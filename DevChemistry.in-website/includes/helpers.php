<?php
// ===============================
// Common Helpers
// ===============================

function e($str): string {
  return htmlspecialchars((string)$str, ENT_QUOTES, "UTF-8");
}

function redirect($url): void {
  header("Location: " . $url);
  exit;
}

function is_post(): bool {
  return ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
}

function post($key, $default = "") {
  return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

function get($key, $default = "") {
  return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}
