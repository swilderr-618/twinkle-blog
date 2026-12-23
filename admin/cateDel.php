<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hasChild = (int)$db->fetchColumn("SELECT COUNT(*) FROM category WHERE pid=?", "i", array($id));
if ($hasChild > 0) { adminAlertRedirect('存在子分类，不能删除', 'cateList.php'); }
$hasBlog = (int)$db->fetchColumn("SELECT COUNT(*) FROM bloginfo WHERE blogCID=?", "i", array($id));
if ($hasBlog > 0) { adminAlertRedirect('分类下存在博客，不能删除', 'cateList.php'); }
$db->execute("DELETE FROM category WHERE id=?", "i", array($id));
header('Location: cateList.php');
exit;