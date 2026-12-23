<?php
require_once __DIR__ . '/user_lib/user_function.php';
userStartSession();
if (!userIsLogin()) {
    userAlertRedirect('请先登录', 'login.php');
}
$db = UserDB::getInstance();
$u = userCurrent();
$oldID = $u['userID'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curPwd  = isset($_POST['curPwd'])    ? trim($_POST['curPwd'])    : '';
    $newID   = isset($_POST['newUserID']) ? trim($_POST['newUserID']) : '';
    $newPwd  = isset($_POST['newPwd'])    ? $_POST['newPwd']          : '';
    $newPwd2 = isset($_POST['newPwd2'])   ? $_POST['newPwd2']         : '';

    if (!$db->fetchRow("SELECT * FROM userinfo WHERE userID=? AND userPwd=?", "ss", array($oldID, $curPwd))) {
        $error = '当前密码错误';
    } else {
        if ($newID === '') { $newID = $oldID; }
        if ($newID !== $oldID) {
            if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $newID)) {
                $error = '新账号需为3-20位字母、数字或下划线';
            } elseif ($db->fetchRow("SELECT userID FROM userinfo WHERE userID=?", "s", array($newID))) {
                $error = '该账号已被占用';
            }
        }
        if ($error === '' && $newPwd !== '') {
            if (strlen($newPwd) < 6) { $error = '新密码不能少于6位'; }
            elseif ($newPwd !== $newPwd2) { $error = '两次新密码不一致'; }
        }
        if ($error === '') {
            if ($newID !== $oldID) {
                $db->execute("UPDATE bloginfo SET userID=? WHERE userID=?", "ss", array($newID, $oldID));
                $db->execute("UPDATE comments SET userID=? WHERE userID=?", "ss", array($newID, $oldID));
                $db->execute("UPDATE likes SET userID=? WHERE userID=?", "ss", array($newID, $oldID));
                $db->execute("UPDATE userinfo SET userID=? WHERE userID=?", "ss", array($newID, $oldID));
            }
            if ($newPwd !== '') {
                $db->execute("UPDATE userinfo SET userPwd=? WHERE userID=?", "ss", array($newPwd, $newID));
            }
            $row = $db->fetchRow("SELECT * FROM userinfo WHERE userID=?", "s", array($newID));
            $_SESSION['user'] = $row;
            $_SESSION['userID'] = $row['userID'];
            userSetFlash('success', '资料修改成功');
            header('Location: profile.php');
            exit;
        }
    }
}
$flash = userGetFlash();
require_once __DIR__ . '/view/profile.html';