<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userID  = isset($_POST['userID'])  ? trim($_POST['userID'])  : '';
    $userPwd = isset($_POST['userPwd']) ? $_POST['userPwd']       : '';
    $pwd2    = isset($_POST['userPwd2'])? $_POST['userPwd2']      : '';
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $userID)) { $error = '账号需为3-20位字母、数字或下划线'; }
    elseif (strlen($userPwd) < 6) { $error = '密码不能少于6位'; }
    elseif ($userPwd !== $pwd2) { $error = '两次密码不一致'; }
    else {
        if ($db->fetchRow("SELECT userID FROM userinfo WHERE userID=?", "s", array($userID))) {
            $error = '该账号已存在';
        } else {
            $db->execute("INSERT INTO userinfo(userID,userPwd) VALUES(?,?)", "ss", array($userID, $userPwd));
            adminSetFlash('success', '用户添加成功');
            header('Location: userList.php');
            exit;
        }
    }
}
require_once __DIR__ . '/view/userAdd.html';