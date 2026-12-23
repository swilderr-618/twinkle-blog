<?php require_once __DIR__ . '/checkLogin.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>Twinkle's admin</title>

    <link rel="stylesheet" href="css/admin.css?v=20261223r8">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-side">
        <div class="logo"><img class="logo-icon" src="../images/twinkle-mascot.png" alt="">Twinkle's admin</div>
        <ul>
            <li class="title">博客管理</li>
            <li><a href="blogList.php" target="contentFrame">📄 博客审核/管理</a></li>
            <li class="title">分类管理</li>
            <li><a href="cateList.php" target="contentFrame">📂 查看分类</a></li>
            <li><a href="cateAdd.php" target="contentFrame">➕ 添加分类</a></li>
            <li class="title">评论管理</li>
            <li><a href="commentList.php" target="contentFrame">💬 评论列表</a></li>
            <li class="title">用户管理</li>
            <li><a href="userList.php" target="contentFrame">👤 用户列表</a></li>
            <li><a href="userAdd.php" target="contentFrame">➕ 添加用户</a></li>
            <li class="title">文件管理</li>
            <li><a href="userFileList.php" target="contentFrame">📄 用户上传文件</a></li>
            <li><a href="fileLibrary.php" target="contentFrame">📁 上传文件库</a></li>
        </ul>
    </aside>

    <div class="admin-main">
        <header class="admin-header">
            <div class="current">当前位置：<span id="righttitle">博客管理</span></div>
            <div class="right">
                <span>管理员：<?= ah(isset($_SESSION['adminName']) ? $_SESSION['adminName'] : $_SESSION['adminID']) ?></span>
                <a href="../index.php" target="_blank">访问前台</a>
                <a href="logout.php">退出</a>
            </div>
        </header>
        <div class="admin-body">
            <iframe src="blogList.php" name="contentFrame" frameborder="0" onload="syncThemeToFrame()"></iframe>
        </div>
    </div>
</div>

<script>
    function getTheme() {
        return localStorage.getItem('twinkle_theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        var btn = document.getElementById('adminThemeToggle');
        if (btn) btn.innerText = theme === 'dark' ? '☀' : '☾';
        localStorage.setItem('twinkle_theme', theme);
        syncThemeToFrame();
    }

    function syncThemeToFrame() {
        var frame = document.querySelector('iframe[name="contentFrame"]');
        if (!frame) return;
        try {
            var doc = frame.contentDocument || frame.contentWindow.document;
            if (!doc) return;
            if (getTheme() === 'dark') {
                doc.documentElement.setAttribute('data-theme', 'dark');
            } else {
                doc.documentElement.removeAttribute('data-theme');
            }
        } catch (e) {}
    }

    (function () {
        var btn = document.getElementById('adminThemeToggle');
        if (btn) {
            btn.innerText = getTheme() === 'dark' ? '☀' : '☾';
            btn.addEventListener('click', function () {
                applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
            });
        }
        var links = document.querySelectorAll('.admin-side li a');
        links.forEach(function (a) {
            a.addEventListener('click', function () {
                links.forEach(function (x) { x.classList.remove('active'); });
                a.classList.add('active');
            });
        });
        if (links.length) links[0].classList.add('active');
    })();
</script>
</body>
</html>