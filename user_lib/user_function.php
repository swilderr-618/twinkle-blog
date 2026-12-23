<?php
require_once __DIR__ . '/UserDB.php';

function userStartSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name('BLOG_USER_SESSION');
        session_start();
    }
}

function uh($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function userSetFlash($type, $msg)
{
    userStartSession();
    $_SESSION['user_flash'] = array('type' => $type, 'msg' => $msg);
}

function userGetFlash()
{
    userStartSession();
    if (empty($_SESSION['user_flash'])) {
        return null;
    }
    $f = $_SESSION['user_flash'];
    unset($_SESSION['user_flash']);
    return $f;
}

function userAlertRedirect($msg, $url = '', $time = 1500)
{
    $urlJs = $url === '' ? 'history.back();' : 'location.href=' . json_encode($url) . ';';
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>提示</title><style>'
        . 'body{font-family:"Microsoft YaHei",sans-serif;background-image: url("../images/bg.jpg");
    background-repeat: no-repeat;
    background-position: center center;
    background-size: cover;
    background-attachment: fixed;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}'
        . '.box{background:#FEF8DF;padding:30px 40px;border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,.1);text-align:center}'
        . '.btn{display:inline-block;background:#963126;color:#fff;padding:8px 24px;border-radius:4px;text-decoration:none;margin-top:12px}'
        . '</style></head><body><div class="box"><div>' . uh($msg) . '</div>'
        . '<a class="btn" href="' . uh($url ? $url : 'javascript:history.back();') . '">确定</a></div>'
        . '<script>setTimeout(function(){' . $urlJs . '},' . (int)$time . ');</script>'
        . '</body></html>';
    exit();
}

function userGetSubTree($data, $pid = 0, $lev = 0, &$tree = null)
{
    if ($tree === null) {
        $tree = array();
    }
    foreach ($data as $value) {
        if ((int)$value['pid'] === (int)$pid) {
            $value['lev'] = $lev;
            $prefix = $lev == 0 ? '' : str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $lev);
            $value['cNameDisplay'] = $prefix . uh($value['cName']);
            $tree[] = $value;
            userGetSubTree($data, $value['id'], $lev + 1, $tree);
        }
    }
    return $tree;
}

function userCurrent()
{
    userStartSession();
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function userIsLogin()
{
    return userCurrent() !== null;
}