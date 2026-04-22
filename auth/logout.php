<?php
// auth/logout.php
require_once __DIR__ . '/../config/db.php';
session_destroy();
header('Location: ' . SITE_URL . '/index.php');
exit;
