<?php
require_once __DIR__ . '/checkLogin.php';
require_once __DIR__ . '/admin_lib/AdminPage.php';

$db = AdminDB::getInstance();
if (isset($_GET['act'], $_GET['id']) && $_GET['act'] === 'del') {
    $id = $_GET['id'];
    $db->execute("DELETE FROM userinfo WHERE userID=?", "s", array($id));
    $db->execute("DELETE FROM bloginfo WHERE userID=?", "s", array($id));
    $db->execute("DELETE FROM comments WHERE userID=?", "s", array($id));
    $db->execute("DELETE FROM likes WHERE userID=?", "s", array($id));
    adminSetFlash('success', '用户已删除');
    header('Location: userList.php');
    exit;
}
$kw = isset($_GET['kw']) ? trim($_GET['kw']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$where = "1=1"; $types = ""; $params = array();
if ($kw !== '') {
    $where .= " AND userID LIKE ?";
    $types .= "s";
    $params[] = "%$kw%";
}
$total = (int)$db->fetchColumn("SELECT COUNT(*) FROM userinfo WHERE $where", $types, $params);
$query = array();
if ($kw !== '') { $query['kw'] = $kw; }
$pager = new AdminPage($total, A_PAGE_SIZE, $page, $query);
$offset = $pager->offset();
$rows = $db->fetchAll("SELECT * FROM userinfo WHERE $where ORDER BY userID ASC LIMIT $offset, " . A_PAGE_SIZE, $types, $params);
$pageHtml = $pager->render();
$flash = adminGetFlash();
require_once __DIR__ . '/view/userList.html';