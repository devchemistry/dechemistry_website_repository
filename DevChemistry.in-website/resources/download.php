<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/helpers.php";

$pdo = db();

$id = (int) get("id", 0);
if ($id <= 0) {
  http_response_code(404);
  die("Invalid resource.");
}

// Only allow active + published PDFs
$stmt = $pdo->prepare("
  SELECT id, title, type, file_path, is_active, status, force_download
  FROM resources
  WHERE id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r) {
  http_response_code(404);
  die("Resource not found.");
}

if (($r["type"] ?? "") !== "pdf") {
  http_response_code(403);
  die("This resource is not a PDF.");
}

if ((int)($r["is_active"] ?? 0) !== 1 || ($r["status"] ?? "") !== "published") {
  http_response_code(403);
  die("This resource is not available.");
}

$filePath = trim((string)($r["file_path"] ?? ""));
if ($filePath === "") {
  http_response_code(404);
  die("File missing.");
}

// file_path is stored like: /uploads/resources/filename.pdf
$fullPath = realpath(__DIR__ . "/.." . $filePath);

// Security check: file must exist inside uploads/resources
$uploadsDir = realpath(__DIR__ . "/../uploads/resources");
if (!$fullPath || !$uploadsDir || strpos($fullPath, $uploadsDir) !== 0) {
  http_response_code(403);
  die("Invalid file path.");
}

if (!file_exists($fullPath)) {
  http_response_code(404);
  die("File not found on server.");
}

// Create safe filename
$title = trim((string)($r["title"] ?? "resource"));
$safeName = preg_replace("/[^a-zA-Z0-9\-_ ]+/", "", $title);
$safeName = trim($safeName);
if ($safeName === "") $safeName = "resource";
$downloadName = $safeName . ".pdf";

$size = filesize($fullPath);

// Decide whether to force download or allow inline open
$force = (int)($r["force_download"] ?? 0) === 1;

// Headers
header("Content-Type: application/pdf");
header("Content-Length: " . $size);

if ($force) {
  header('Content-Disposition: attachment; filename="' . $downloadName . '"');
} else {
  header('Content-Disposition: inline; filename="' . $downloadName . '"');
}

header("X-Content-Type-Options: nosniff");
header("Cache-Control: private, max-age=0, no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Output file
readfile($fullPath);
exit;
