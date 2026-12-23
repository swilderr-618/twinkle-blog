<?php
require_once __DIR__ . '/user_lib/user_function.php';
require_once __DIR__ . '/user_lib/UserUpload.php';
userStartSession();

if (!userIsLogin()) {
    userAlertRedirect('请先登录后再发表博客', 'login.php');
}
$db = UserDB::getInstance();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = isset($_POST['blogTitle'])   ? trim($_POST['blogTitle'])   : '';
    $cid     = isset($_POST['blogCID'])     ? (int)$_POST['blogCID']      : 0;
    $desc    = isset($_POST['blogDesc'])    ? trim($_POST['blogDesc'])    : '';
    $content = isset($_POST['blogContent']) ? trim($_POST['blogContent']) : '';

    if ($title === '' || mb_strlen($title, 'UTF-8') > 100) {
        $error = '标题不能为空且不超过100字';
    } elseif ($cid <= 0) {
        $error = '请选择博客分类';
    } elseif ($content === '') {
        $error = '正文内容不能为空';
    } else {
        $cover = null; $video = null; $fileUrl = null; $fileName = null;
        if (!empty($_FILES['cover']['name'])) {
            $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
            $videoExts = array('mp4', 'webm', 'ogg');
            if (in_array($ext, $videoExts, true)) {
                $up = new UserUpload(U_UPLOAD_PATH . '/video', 52428800, $videoExts);
                $video = $up->upload($_FILES['cover']);
                if ($video === false) { $error = '视频上传失败：' . $up->getError(); }
            } else {
                $up = new UserUpload(U_UPLOAD_PATH . '/cover', 5242880, array('jpg','jpeg','png','gif','webp'));
                $cover = $up->upload($_FILES['cover']);
                if ($cover === false) { $error = '封面上传失败：' . $up->getError(); }
            }
        }
        if ($error === '' && !empty($_FILES['attachment']['name'])) {
            $up = new UserUpload(U_UPLOAD_PATH . '/file');
            $fileUrl = $up->upload($_FILES['attachment']);
            if ($fileUrl === false) { $error = '附件上传失败：' . $up->getError(); }
            else { $fileName = $_FILES['attachment']['name']; }
        }
        if ($error === '') {
            $u = userCurrent();
            $db->execute(
                "INSERT INTO bloginfo(blogTitle,blogDesc,blogCID,userID,blogPicUrl,blogVideoUrl,fileName,fileUrl,blogContent,status)
                 VALUES(?,?,?,?,?,?,?,?,?,0)",
                "ssissssss",
                array($title, $desc, $cid, $u['userID'], $cover, $video, $fileName, $fileUrl, $content)
            );
            userSetFlash('success', '博客已提交，等待管理员审核');
            header('Location:index.php');
            exit;
        }
    }
}
$cateArr = userGetSubTree($db->fetchAll("SELECT * FROM category ORDER BY id ASC"));
require_once __DIR__ . '/view/publish.html';