<?php
require_once __DIR__ . '/checkLogin.php';

$db   = AdminDB::getInstance();
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($type === 'user') {
    $row = $db->fetchRow("SELECT fileUrl, fileName, blogID FROM bloginfo WHERE blogID=?", "i", array($id));
    if (!$row || empty($row['fileUrl'])) {
        adminAlertRedirect('附件不存在', 'userFileList.php');
    }
    $path = A_UPLOAD_PATH . '/file/' . basename($row['fileUrl']);
    if (!is_file($path)) {
        adminAlertRedirect('附件文件已丢失', 'userFileList.php');
    }
    $db->execute("UPDATE bloginfo SET downloads=downloads+1 WHERE blogID=?", "i", array($id));
    $name = $row['fileName'] ? $row['fileName'] : basename($path);
} elseif ($type === 'lib') {
    $row = $db->fetchRow("SELECT fileUrl, fileName FROM fileinfo WHERE id=?", "i", array($id));
    if (!$row || empty($row['fileUrl'])) {
        adminAlertRedirect('文件不存在', 'fileLibrary.php');
    }
    $path = A_UPLOAD_PATH . '/library/' . basename($row['fileUrl']);
    if (!is_file($path)) {
        adminAlertRedirect('文件已丢失', 'fileLibrary.php');
    }
    $db->execute("UPDATE fileinfo SET downloads=downloads+1 WHERE id=?", "i", array($id));
    $name = $row['fileName'] ? $row['fileName'] : basename($path);
} else {
    adminAlertRedirect('无效的下载参数', 'index.php');
}

$name = preg_replace('/[\r\n"\\\\\/]/', '', $name);

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $name . '"; filename*=UTF-8\'\'' . rawurlencode($name));
header('Content-Length: ' . filesize($path));
header('Pragma: no-cache');
header('Expires: 0');
readfile($path);
exit;