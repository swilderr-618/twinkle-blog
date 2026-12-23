<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cur = $db->fetchRow("SELECT * FROM category WHERE id=?", "i", array($id));
if (!$cur) { header('Location: cateList.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cName = isset($_POST['cName']) ? trim($_POST['cName']) : '';
    $pid = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;
    if ($cName === '') { $error = '分类名称不能为空'; }
    elseif ($pid === $id) { $error = '上级分类不能选自己'; }
    else {
        $db->execute("UPDATE category SET cName=?, pid=? WHERE id=?", "sii", array($cName, $pid, $id));
        header('Location: cateList.php');
        exit;
    }
}
$rows = $db->fetchAll("SELECT * FROM category WHERE id<>? ORDER BY id ASC", "i", array($id));
$cateArr = adminGetSubTree($rows, 0, 0);
require_once __DIR__ . '/view/cateEdit.html';