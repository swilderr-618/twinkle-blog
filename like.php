<?php
require_once __DIR__ . '/user_lib/user_function.php';
header('Content-Type: application/json; charset=utf-8');
userStartSession();

if (!userIsLogin()) {
    echo json_encode(array('ok' => false, 'msg' => '请先登录后再点赞'));
    exit;
}
$db = UserDB::getInstance();
$blogID = isset($_POST['blogID']) ? (int)$_POST['blogID'] : 0;
$u = userCurrent();
$uid = $u['userID'];

if (!$db->fetchRow("SELECT blogID FROM bloginfo WHERE blogID=? AND status=1", "i", array($blogID))) {
    echo json_encode(array('ok' => false, 'msg' => '博客不存在'));
    exit;
}

$exists = $db->fetchRow("SELECT id FROM likes WHERE blogID=? AND userID=?", "is", array($blogID, $uid));
if ($exists) {
    $db->execute("DELETE FROM likes WHERE blogID=? AND userID=?", "is", array($blogID, $uid));
    $db->execute("UPDATE bloginfo SET blogLikes=GREATEST(blogLikes-1,0) WHERE blogID=?", "i", array($blogID));
    $liked = false;
} else {
    $db->execute("INSERT INTO likes(blogID,userID) VALUES(?,?)", "is", array($blogID, $uid));
    $db->execute("UPDATE bloginfo SET blogLikes=blogLikes+1 WHERE blogID=?", "i", array($blogID));
    $liked = true;
}
$likes = (int)$db->fetchColumn("SELECT blogLikes FROM bloginfo WHERE blogID=?", "i", array($blogID));
echo json_encode(array('ok' => true, 'liked' => $liked, 'likes' => $likes));