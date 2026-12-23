<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
if (isset($_GET['act'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $act = $_GET['act'];
    if ($act === 'hide') $db->execute("UPDATE comments SET status=0 WHERE id=?", "i", array($id));
    if ($act === 'show') $db->execute("UPDATE comments SET status=1 WHERE id=?", "i", array($id));
    if ($act === 'del')  $db->execute("DELETE FROM comments WHERE id=?", "i", array($id));
    header('Location: commentList.php');
    exit;
}
$rows = $db->fetchAll("SELECT c.*, b.blogTitle FROM comments c LEFT JOIN bloginfo b ON c.blogID=b.blogID ORDER BY c.id DESC");
require_once __DIR__ . '/view/commentList.html';