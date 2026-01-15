<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();

if (!is_post()) {
  http_response_code(405);
  die("Method Not Allowed");
}

$id = (int)post("id", 0);
$category = post("category");
$question = post("question");
$answer = post("answer");
$sort_order = (int)post("sort_order", 0);
$status = post("status");

$pdo = db();

if ($id > 0) {
  $stmt = $pdo->prepare("UPDATE faqs
    SET category=:category, question=:question, answer=:answer, sort_order=:sort_order, status=:status
    WHERE id=:id");
  $stmt->execute([
    ":category"=>$category,
    ":question"=>$question,
    ":answer"=>$answer,
    ":sort_order"=>$sort_order,
    ":status"=>$status,
    ":id"=>$id
  ]);
} else {
  $stmt = $pdo->prepare("INSERT INTO faqs (category, question, answer, sort_order, status)
    VALUES (:category,:question,:answer,:sort_order,:status)");
  $stmt->execute([
    ":category"=>$category,
    ":question"=>$question,
    ":answer"=>$answer,
    ":sort_order"=>$sort_order,
    ":status"=>$status
  ]);
}

redirect(BASE_URL . "/dc-admin/faqs/");
?>
