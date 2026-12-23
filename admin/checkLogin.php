<?php
require_once __DIR__ . '/admin_lib/admin_function.php';
adminStartSession();
if (!isset($_SESSION['adminID']) || !isset($_SESSION['admin_role']) || (int)$_SESSION['admin_role'] !== 1) {
    header('Location: login.php');
    exit;
}