<?php
require_once __DIR__ . '/user_lib/user_function.php';
userStartSession();

if (!userIsLogin()) {
    userAlertRedirect('请先登录后再下载附件', 'login.php');
}
$db = UserDB::getInstance();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = $db->fetchRow("SELECT fileUrl,fileName,blogID FROM bloginfo WHERE blogID=?", "i", array($id));
if (!$row || empty($row['fileUrl'])) {
    userAlertRedirect('附件不存在', 'index.php');
}
$path = U_UPLOAD_PATH . '/file/' . basename($row['fileUrl']);
if (!is_file($path)) {
    userAlertRedirect('附件文件已丢失', 'index.php');
}
$db->execute("UPDATE bloginfo SET downloads=downloads+1 WHERE blogID=?", "i", array($id));
$name = $row['fileName'] ? $row['fileName'] : basename($path);
$name = preg_replace('/[\r\n"\\\\\/]/', '', $name);

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $name . '"; filename*=UTF-8\'\'' . rawurlencode($name));
header('Content-Length: ' . filesize($path));
readfile($path);
exit;