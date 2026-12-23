<?php
require_once __DIR__ . '/user_lib/user_function.php';
userStartSession();
session_destroy();
header('Location:index.php');
exit;