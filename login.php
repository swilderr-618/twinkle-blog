<?php
require_once __DIR__ . '/user_lib/user_function.php';
require_once __DIR__ . '/user_lib/UserCode.php';
userStartSession();

if (userIsLogin()) {
    header('Location:index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userID  = isset($_POST['userID'])  ? trim($_POST['userID'])  : '';
    $userPwd = isset($_POST['userPwd']) ? trim($_POST['userPwd']) : '';
    $code    = isset($_POST['code'])    ? $_POST['code']          : '';

    if (!UserCode::verify($code, 'user_verify')) {
        $error = '验证码错误';
    } elseif ($userID === '' || $userPwd === '') {
        $error = '账号和密码不能为空';
    } else {
        $db = UserDB::getInstance();
        $row = $db->fetchRow("SELECT * FROM userinfo WHERE userID=? AND userPwd=?", "ss", array($userID, $userPwd));
        if (!$row) {
            $error = '账号或密码错误';
        } else {
            $_SESSION['user'] = $row;
            $_SESSION['userID'] = $row['userID'];
            $_SESSION['user_role'] = 0;
            userSetFlash('success', '登录成功，欢迎 ' . $row['userID']);
            header('Location:index.php');
            exit;
        }
    }
}
require_once __DIR__ . '/view/login.html';