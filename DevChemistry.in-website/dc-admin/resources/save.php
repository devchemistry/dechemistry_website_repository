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
$title = post("title");
$category = post("category");
$type = post("type");
$url = post("url");
$class_level = post("class_level");
$exam = post("exam");
$status = post("status");

$pdo = db();

if ($id > 0) {
  $stmt = $pdo->prepare("UPDATE resources
    SET title=:title, category=:category, type=:type, url=:url, class_level=:class_level, exam=:exam, status=:status
    WHERE id=:id");
  $stmt->execute([
    ":title"=>$title,
    ":category"=>$category,
    ":type"=>$type,
    ":url"=>$url,
    ":class_level"=>$class_level,
    ":exam"=>$exam,
    ":status"=>$status,
    ":id"=>$id
  ]);
} else {
  $stmt = $pdo->prepare("INSERT INTO resources (title, category, type, url, class_level, exam, status, created_at)
    VALUES (:title,:category,:type,:url,:class_level,:exam,:status,NOW())");
  $stmt->execute([
    ":title"=>$title,
    ":category"=>$category,
    ":type"=>$type,
    ":url"=>$url,
    ":class_level"=>$class_level,
    ":exam"=>$exam,
    ":status"=>$status
  ]);
}

redirect(BASE_URL . "/dc-admin/resources/");
?>
