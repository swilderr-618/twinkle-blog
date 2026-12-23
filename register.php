<?php
require_once __DIR__ . '/user_lib/user_function.php';
require_once __DIR__ . '/user_lib/UserCode.php';
userStartSession();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userID = isset($_POST['userID'])   ? trim($_POST['userID']) : '';
    $pwd    = isset($_POST['userPwd'])  ? $_POST['userPwd']      : '';
    $pwd2   = isset($_POST['userPwd2']) ? $_POST['userPwd2']     : '';
    $code   = isset($_POST['code'])     ? $_POST['code']         : '';

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $userID)) {
        $error = '账号需为3-20位字母、数字或下划线';
    } elseif (strlen($pwd) < 6) {
        $error = '密码长度不能少于6位';
    } elseif ($pwd !== $pwd2) {
        $error = '两次输入的密码不一致';
    } elseif (!UserCode::verify($code, 'user_verify')) {
        $error = '验证码错误';
    } else {
        $db = UserDB::getInstance();
        if ($db->fetchRow("SELECT userID FROM userinfo WHERE userID=?", "s", array($userID))) {
            $error = '该账号已被注册';
        } else {
            $db->execute("INSERT INTO userinfo(userID,userPwd) VALUES(?,?)", "ss", array($userID, $pwd));
            userSetFlash('success', '注册成功，请登录');
            header('Location: login.php');
            exit;
        }
    }
}
require_once __DIR__ . '/view/register.html';