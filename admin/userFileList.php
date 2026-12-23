<?php
require_once __DIR__ . '/checkLogin.php';
require_once __DIR__ . '/admin_lib/AdminPage.php';

$db = AdminDB::getInstance();
if (isset($_GET['act']) && $_GET['act'] === 'del' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $row = $db->fetchRow("SELECT fileUrl FROM bloginfo WHERE blogID=?", "i", array($id));
    if ($row && !empty($row['fileUrl'])) {
        $path = A_UPLOAD_PATH . '/file/' . basename($row['fileUrl']);
        if (is_file($path)) { unlink($path); }
        $db->execute("UPDATE bloginfo SET fileUrl=NULL, fileName=NULL WHERE blogID=?", "i", array($id));
    }
    header('Location: userFileList.php');
    exit;
}

$kw   = isset($_GET['kw']) ? trim($_GET['kw']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$where = "fileUrl IS NOT NULL AND fileUrl <> ''";
$types = ""; $params = array();
if ($kw !== '') {
    $where .= " AND (blogTitle LIKE ? OR fileName LIKE ? OR userID LIKE ?)";
    $types .= "sss";
    $params[] = "%$kw%"; $params[] = "%$kw%"; $params[] = "%$kw%";
}
$total = (int)$db->fetchColumn("SELECT COUNT(*) FROM bloginfo WHERE $where", $types, $params);
$query = array();
if ($kw !== '') { $query['kw'] = $kw; }
$pager = new AdminPage($total, A_PAGE_SIZE, $page, $query);
$offset = $pager->offset();
$rows = $db->fetchAll("SELECT blogID, blogTitle, userID, fileName, fileUrl, downloads, status, blogDate FROM bloginfo WHERE $where ORDER BY blogDate DESC LIMIT $offset, " . A_PAGE_SIZE, $types, $params);
foreach ($rows as $k => $v) {
    $path = A_UPLOAD_PATH . '/file/' . basename($v['fileUrl']);
    $rows[$k]['fileSize'] = is_file($path) ? filesize($path) : 0;
    $rows[$k]['fileExist'] = is_file($path);
}
$statusText = array(0 => '待审核', 1 => '已发布', 2 => '已驳回');
$pageHtml = $pager->render();
require_once __DIR__ . '/view/userFileList.html';