<?php
require_once __DIR__ . '/user_lib/user_function.php';
userStartSession();
$db = UserDB::getInstance();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$blog = $db->fetchRow(
    "SELECT b.*, c.cName FROM bloginfo b
     LEFT JOIN category c ON b.blogCID=c.id
     WHERE b.blogID=? AND b.status=1",
    "i", array($id)
);
if (!$blog) {
    userAlertRedirect('博客不存在或尚未通过审核', 'index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!userIsLogin()) {
        userAlertRedirect('请先登录后再发表评论', 'login.php');
    }
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    if ($content === '') {
        userAlertRedirect('评论内容不能为空', 'blog.php?id=' . $id);
    } elseif (mb_strlen($content, 'UTF-8') > 500) {
        userAlertRedirect('评论内容不能超过500字', 'blog.php?id=' . $id);
    }
    $u = userCurrent();
    $db->execute("INSERT INTO comments(blogID,userID,content) VALUES(?,?,?)", "iss", array($id, $u['userID'], $content));
    userAlertRedirect('评论发表成功', 'blog.php?id=' . $id);
}

$db->execute("UPDATE bloginfo SET blogViews=blogViews+1 WHERE blogID=?", "i", array($id));

$comments = $db->fetchAll(
    "SELECT * FROM comments WHERE blogID=? AND status=1 ORDER BY id DESC",
    "i", array($id)
);

$liked = false;
if (userIsLogin()) {
    $u = userCurrent();
    $liked = (bool)$db->fetchRow("SELECT id FROM likes WHERE blogID=? AND userID=?", "is", array($id, $u['userID']));
}

$flash = userGetFlash();
require_once __DIR__ . '/view/blog.html';