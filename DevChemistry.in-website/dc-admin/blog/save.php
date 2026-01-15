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
$slug = post("slug");
$excerpt = post("excerpt");
$content = post("content");
$status = post("status");

$pdo = db();

if ($id > 0) {
  $stmt = $pdo->prepare("UPDATE blog_posts
    SET title=:title, slug=:slug, excerpt=:excerpt, content=:content, status=:status, updated_at=NOW()
    WHERE id=:id");
  $stmt->execute([
    ":title"=>$title,
    ":slug"=>$slug,
    ":excerpt"=>$excerpt,
    ":content"=>$content,
    ":status"=>$status,
    ":id"=>$id
  ]);
} else {
  $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, status, created_at, updated_at)
    VALUES (:title,:slug,:excerpt,:content,:status,NOW(),NOW())");
  $stmt->execute([
    ":title"=>$title,
    ":slug"=>$slug,
    ":excerpt"=>$excerpt,
    ":content"=>$content,
    ":status"=>$status
  ]);
}

redirect(BASE_URL . "/dc-admin/blog/");
?>
