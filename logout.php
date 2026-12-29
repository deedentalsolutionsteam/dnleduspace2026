<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Đăng xuất
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

logoutUser();
header('Location: ' . BASE_URL . '/index.php');
exit;
