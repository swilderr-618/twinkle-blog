<?php
require_once __DIR__ . '/admin_lib/admin_function.php';
adminStartSession();
session_destroy();
header('Location: login.php');
exit;