<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cName = isset($_POST['cName']) ? trim($_POST['cName']) : '';
    $pid = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;
    if ($cName === '') {
        $error = '分类名称不能为空';
    } else {
        $db->insert("INSERT INTO category(cName,pid) VALUES(?,?)", "si", array($cName, $pid));
        header('Location: cateList.php');
        exit;
    }
}
$rows = $db->fetchAll("SELECT * FROM category ORDER BY id ASC");
$cateArr = adminGetSubTree($rows, 0, 0);
require_once __DIR__ . '/view/cateAdd.html';