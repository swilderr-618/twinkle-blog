<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$cur = $db->fetchRow("SELECT * FROM userinfo WHERE userID=?", "s", array($id));
if (!$cur) { adminAlertRedirect('用户不存在', 'userList.php'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userPwd = isset($_POST['userPwd']) ? $_POST['userPwd']       : '';
    $pwd2    = isset($_POST['userPwd2'])? $_POST['userPwd2']      : '';
    if (strlen($userPwd) < 6) { $error = '密码不能少于6位'; }
    elseif ($userPwd !== $pwd2) { $error = '两次密码不一致'; }
    else {
        $db->execute("UPDATE userinfo SET userPwd=? WHERE userID=?", "ss", array($userPwd, $id));
        adminSetFlash('success', '密码修改成功');
        header('Location: userList.php');
        exit;
    }
}
require_once __DIR__ . '/view/userEdit.html';