<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/helpers.php";

if (!is_post()) {
  http_response_code(405);
  die("Method Not Allowed");
}

// Honeypot
$honeypot = post("website");
if (!empty($honeypot)) {
  // silently block bots
  redirect(BASE_URL . "/thank-you/");
}

// Validate
$name = post("name");
$phone = post("phone");
$course = post("course");
$message = post("message");

if ($name === "" || $phone === "" || $course === "" || $message === "") {
  redirect(BASE_URL . "/contact/?error=1");
}

// Basic phone cleanup
$phoneClean = preg_replace("/[^0-9]/", "", $phone);
if (strlen($phoneClean) < 10) {
  redirect(BASE_URL . "/contact/?error=2");
}

try {
  $pdo = db();
  $stmt = $pdo->prepare("INSERT INTO enquiries (name, phone, course, message, status, created_at)
                         VALUES (:name, :phone, :course, :message, 'new', NOW())");
  $stmt->execute([
    ":name" => $name,
    ":phone" => $phoneClean,
    ":course" => $course,
    ":message" => $message,
  ]);
} catch (Exception $e) {
  redirect(BASE_URL . "/contact/?error=3");
}

// Redirect to thank you
redirect(BASE_URL . "/thank-you/");
?>
