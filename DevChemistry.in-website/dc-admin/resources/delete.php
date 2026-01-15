<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();

$id = (int)get("id", 0);
if ($id <= 0) redirect(BASE_URL . "/dc-admin/resources/");

$pdo = db();
$stmt = $pdo->prepare("DELETE FROM resources WHERE id=:id");
$stmt->execute([":id"=>$id]);

redirect(BASE_URL . "/dc-admin/resources/");
?>
