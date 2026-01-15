<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/helpers.php";
require_once __DIR__ . "/../includes/auth.php";

admin_logout();
redirect(BASE_URL . "/dc-admin/login.php");
