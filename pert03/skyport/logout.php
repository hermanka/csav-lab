<?php
require __DIR__ . '/_lib.php';
require_login();
session_destroy();
header("Location: index.php");
exit;
?>
