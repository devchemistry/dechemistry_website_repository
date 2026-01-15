<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();

if (!is_post()) {
  http_response_code(405);
  die("Method Not Allowed");
}

$id = (int)post("id");
$status = post("status");

$allowed = ["new", "contacted", "closed"];
if (!in_array($status, $allowed, true)) {
  redirect(BASE_URL . "/dc-admin/enquiries/");
}

$pdo = db();
$stmt = $pdo->prepare("UPDATE enquiries SET status=:status WHERE id=:id");
$stmt->execute([
  ":status" => $status,
  ":id" => $id
]);

redirect(BASE_URL . "/dc-admin/enquiries/");
?>
