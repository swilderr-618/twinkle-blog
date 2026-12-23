<?php
require_once __DIR__ . '/checkLogin.php';
require_once __DIR__ . '/admin_lib/AdminPage.php';

$db = AdminDB::getInstance();

if (isset($_GET['act'], $_GET['id'])) {
    $id  = (int)$_GET['id'];
    $act = $_GET['act'];
    if ($act === 'pass') {
        $db->execute("UPDATE bloginfo SET status=1, rejectReason=NULL WHERE blogID=?", "i", array($id));
    } elseif ($act === 'reject') {
        $reason = isset($_GET['reason']) ? trim($_GET['reason']) : '内容不符合要求';
        if ($reason === '') { $reason = '内容不符合要求'; }
        $db->execute("UPDATE bloginfo SET status=2, rejectReason=? WHERE blogID=?", "si", array($reason, $id));
    } elseif ($act === 'del') {
        $db->execute("DELETE FROM bloginfo WHERE blogID=?", "i", array($id));
        $db->execute("DELETE FROM comments WHERE blogID=?", "i", array($id));
        $db->execute("DELETE FROM likes WHERE blogID=?", "i", array($id));
    }
    header('Location: blogList.php');
    exit;
}

$status = isset($_GET['status']) && $_GET['status'] !== '' ? (int)$_GET['status'] : -1;
$kw     = isset($_GET['kw']) ? trim($_GET['kw']) : '';
$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$where = "1=1";
$types = "";
$params = array();
if ($status >= 0) {
    $where .= " AND b.status=?";
    $types .= "i";
    $params[] = $status;
}
if ($kw !== '') {
    $where .= " AND b.blogTitle LIKE ?";
    $types .= "s";
    $params[] = "%$kw%";
}

$total = (int)$db->fetchColumn("SELECT COUNT(*) FROM bloginfo b WHERE $where", $types, $params);
$query = array();
if ($status >= 0) { $query['status'] = $status; }
if ($kw !== '') { $query['kw'] = $kw; }

$pager = new AdminPage($total, A_PAGE_SIZE, $page, $query);
$offset = $pager->offset();

$rows = $db->fetchAll(
    "SELECT b.*, c.cName,
            (SELECT COUNT(*) FROM comments WHERE blogID=b.blogID) AS cmtCnt
     FROM bloginfo b
     LEFT JOIN category c ON b.blogCID=c.id
     WHERE $where
     ORDER BY b.status ASC, b.blogID DESC
     LIMIT $offset, " . A_PAGE_SIZE,
    $types, $params
);
$statusText = array(0 => '待审核', 1 => '已发布', 2 => '已驳回');
$pageHtml = $pager->render();

require_once __DIR__ . '/view/blogList.html';