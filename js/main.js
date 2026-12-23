document.addEventListener('DOMContentLoaded', function () {
    var cur = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.topbar nav a').forEach(function (a) {
        var href = a.getAttribute('href') || '';
        if (href === cur) a.classList.add('active');
    });

    var coverInput = document.getElementById('coverInput');
    var mediaPreview = document.getElementById('mediaPreview');
    if (coverInput && mediaPreview) {
        var previewUrl = null;
        coverInput.addEventListener('change', function () {
            if (previewUrl) { URL.revokeObjectURL(previewUrl); previewUrl = null; }
            mediaPreview.innerHTML = '';
            var file = this.files && this.files[0];
            if (!file) { mediaPreview.hidden = true; return; }
            var isVideo = file.type.indexOf('video/') === 0 || /\.(mp4|webm|ogg)$/i.test(file.name);
            previewUrl = URL.createObjectURL(file);
            var limit = isVideo ? 52428800 : 5242880;
            var tip = document.createElement('div');
            tip.className = 'media-preview-tip' + (file.size > limit ? ' is-over-limit' : '');
            tip.textContent = (isVideo ? '🎬 视频预览：' : '🖼 封面预览：') + file.name + '（' + (file.size / 1048576).toFixed(2) + ' MB）'
                + (file.size > limit ? ' — 超过' + (isVideo ? 50 : 5) + 'MB 上限，请换一个更小的文件' : '');
            mediaPreview.appendChild(tip);
            var el = document.createElement(isVideo ? 'video' : 'img');
            if (isVideo) {
                el.controls = true;
                el.playsInline = true;
                el.preload = 'metadata';
            }
            el.className = 'media-preview-file';
            el.src = previewUrl;
            mediaPreview.appendChild(el);
            mediaPreview.hidden = false;
        });
    }

    var btn = document.querySelector('.like-btn');
    if (!btn) return;
    btn.addEventListener('click', function () {
        var blogID = this.dataset.id;
        var self = this;
        fetch('like.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'blogID=' + encodeURIComponent(blogID)
        }).then(function (r) { return r.json(); }).then(function (data) {
            if (!data.ok) { alert(data.msg); return; }
            document.getElementById('likeNum').innerText = data.likes;
            self.classList.toggle('active', data.liked);
        });
    });
});