<?php
/**
 * API: Logout
 * Destroy session dan redirect ke halaman login
 */
require_once __DIR__ . '/../config/auth.php';

do_logout();
header("Location: ../halaman_login_admin/index.php");
exit;
