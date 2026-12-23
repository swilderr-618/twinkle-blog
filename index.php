<?php
require_once __DIR__ . '/user_lib/user_function.php';
require_once __DIR__ . '/user_lib/UserPage.php';
userStartSession();
$db = UserDB::getInstance();

$cid  = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;
$kw   = isset($_GET['kw']) ? trim($_GET['kw']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$where = "b.status=1";
$types = "";
$params = array();
if ($cid > 0) {
    $where .= " AND b.blogCID=?";
    $types .= "i";
    $params[] = $cid;
}
if ($kw !== '') {
    $where .= " AND (b.blogTitle LIKE ? OR b.blogDesc LIKE ?)";
    $types .= "ss";
    $params[] = "%$kw%";
    $params[] = "%$kw%";
}

$total = (int)$db->fetchColumn("SELECT COUNT(*) FROM bloginfo b WHERE $where", $types, $params);
$query = array_filter(array('cid' => $cid ? $cid : null, 'kw' => $kw ? $kw : null));
$pager = new UserPage($total, U_PAGE_SIZE, $page, $query);
$offset = $pager->offset();

$blogs = $db->fetchAll(
    "SELECT b.*, c.cName FROM bloginfo b
     LEFT JOIN category c ON b.blogCID=c.id
     WHERE $where ORDER BY b.blogDate DESC LIMIT $offset, " . U_PAGE_SIZE,
    $types, $params
);

$cateArr = userGetSubTree($db->fetchAll("SELECT * FROM category ORDER BY id ASC"));
$pageHtml = $pager->render();
$flash = userGetFlash();

require_once __DIR__ . '/view/index.html';