<?php
require_once __DIR__ . '/admin_lib/admin_function.php';
require_once __DIR__ . '/admin_lib/Code.php';
adminStartSession();

if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    header('Location: login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userID  = isset($_POST['userID'])  ? trim($_POST['userID'])  : '';
    $userPwd = isset($_POST['userPwd']) ? trim($_POST['userPwd']) : '';
    $code    = isset($_POST['code'])    ? $_POST['code']          : '';

    if (!AdminCode::verify($code, 'admin_verify')) {
        $error = '验证码错误';
    } elseif ($userID === '' || $userPwd === '') {
        $error = '请输入账号和密码';
    } else {
        $db = AdminDB::getInstance();
        $row = $db->fetchRow("SELECT * FROM admininfo WHERE userID=? AND userPwd=?", "ss", array($userID, $userPwd));
        if ($row) {
            $_SESSION['adminID'] = $row['userID'];
            $_SESSION['adminName'] = $row['userID'];
            $_SESSION['admin_role'] = 1;
            header('Location:index.php');
            exit;
        } else {
            $error = '账号或密码错误';
        }
    }
}
require_once __DIR__ . '/view/login.html';