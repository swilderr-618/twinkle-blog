<?php
require_once __DIR__ . '/AdminDB.php';

function adminStartSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name('BLOG_ADMIN_SESSION');
        session_start();
    }
}

function ah($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function adminSetFlash($type, $msg)
{
    adminStartSession();
    $_SESSION['admin_flash'] = array('type' => $type, 'msg' => $msg);
}

function adminGetFlash()
{
    adminStartSession();
    if (empty($_SESSION['admin_flash'])) {
        return null;
    }
    $f = $_SESSION['admin_flash'];
    unset($_SESSION['admin_flash']);
    return $f;
}

function adminAlertRedirect($msg, $url = '', $time = 1500)
{
    $urlJs = $url === '' ? 'history.back();' : 'location.href=' . json_encode($url) . ';';
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>提示</title><style>'
        . 'body{font-family:"Microsoft YaHei",sans-serif;background:#f3e6bf;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;color:#3c2a18}'
        . '.box{background:#fef8df;border:1px solid #e7d7ac;padding:32px 40px;border-radius:12px;box-shadow:0 4px 20px rgba(87,55,22,.10);text-align:center}'
        . '.btn{display:inline-block;background:#963126;color:#fff;padding:9px 26px;border-radius:7px;text-decoration:none;margin-top:16px}'
        . '</style></head><body><div class="box"><div>' . ah($msg) . '</div>'
        . '<a class="btn" href="' . ah($url ? $url : 'javascript:history.back();') . '">确定</a></div>'
        . '<script>setTimeout(function(){' . $urlJs . '},' . (int)$time . ');</script>'
        . '</body></html>';
    exit();
}

function adminGetSubTree($data, $pid = 0, $lev = 0, &$tree = null)
{
    if ($tree === null) {
        $tree = array();
    }
    foreach ($data as $value) {
        if ((int)$value['pid'] === (int)$pid) {
            $value['lev'] = $lev;
            $prefix = $lev == 0 ? '' : str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $lev);
            $value['cNameDisplay'] = $prefix . ah($value['cName']);
            $tree[] = $value;
            adminGetSubTree($data, $value['id'], $lev + 1, $tree);
        }
    }
    return $tree;
}