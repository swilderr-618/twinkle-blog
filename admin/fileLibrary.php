<?php
require_once __DIR__ . '/checkLogin.php';
require_once __DIR__ . '/admin_lib/AdminUpload.php';
require_once __DIR__ . '/admin_lib/AdminPage.php';

$db = AdminDB::getInstance();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['myfile'])) {
    $desc = isset($_POST['fileDesc']) ? trim($_POST['fileDesc']) : '';
    if (empty($_FILES['myfile']['name'])) {
        $error = '请选择文件';
    } else {
        $up = new AdminUpload(A_UPLOAD_PATH . '/library');
        $new = $up->upload($_FILES['myfile']);
        if ($new === false) {
            $error = '上传失败：' . $up->getError();
        } else {
            $origName = $_FILES['myfile']['name'];
            $size = isset($_FILES['myfile']['size']) ? (int)$_FILES['myfile']['size'] : 0;
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $uploader = isset($_SESSION['adminID']) ? $_SESSION['adminID'] : 'admin';
            $db->insert("INSERT INTO fileinfo(fileName,fileUrl,fileSize,fileType,fileDesc,uploader) VALUES(?,?,?,?,?,?)", "ssisss", array($origName, $new, $size, $ext, $desc, $uploader));
            adminSetFlash('success', '文件上传成功');
            header('Location: fileLibrary.php');
            exit;
        }
    }
}

if (isset($_GET['act']) && $_GET['act'] === 'del' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $row = $db->fetchRow("SELECT fileUrl FROM fileinfo WHERE id=?", "i", array($id));
    if ($row && !empty($row['fileUrl'])) {
        $path = A_UPLOAD_PATH . '/library/' . basename($row['fileUrl']);
        if (is_file($path)) { unlink($path); }
        $db->execute("DELETE FROM fileinfo WHERE id=?", "i", array($id));
    }
    header('Location: fileLibrary.php');
    exit;
}

$kw = isset($_GET['kw']) ? trim($_GET['kw']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$where = "1=1"; $types = ""; $params = array();
if ($kw !== '') {
    $where .= " AND (fileName LIKE ? OR fileDesc LIKE ? OR uploader LIKE ?)";
    $types .= "sss";
    $params[] = "%$kw%"; $params[] = "%$kw%"; $params[] = "%$kw%";
}
$total = (int)$db->fetchColumn("SELECT COUNT(*) FROM fileinfo WHERE $where", $types, $params);
$query = array();
if ($kw !== '') { $query['kw'] = $kw; }
$pager = new AdminPage($total, A_PAGE_SIZE, $page, $query);
$offset = $pager->offset();
$rows = $db->fetchAll("SELECT * FROM fileinfo WHERE $where ORDER BY id DESC LIMIT $offset, " . A_PAGE_SIZE, $types, $params);
$pageHtml = $pager->render();
$flash = adminGetFlash();
require_once __DIR__ . '/view/fileLibrary.html';