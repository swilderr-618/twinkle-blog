<?php
require_once __DIR__ . '/checkLogin.php';
$db = AdminDB::getInstance();
$rows = $db->fetchAll("SELECT * FROM category ORDER BY id ASC");
$cateArr = adminGetSubTree($rows, 0, 0);
require_once __DIR__ . '/view/cateList.html';