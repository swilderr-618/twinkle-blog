<?php
class UserUpload
{
    private $saveDir;
    private $maxSize;
    private $allowedExt;
    private $error = '';

    public function __construct($saveDir, $maxSize = 5242880, $allowedExt = null)
    {
        $this->saveDir = rtrim($saveDir, '/\\');
        $this->maxSize = $maxSize;
        $this->allowedExt = $allowedExt ? $allowedExt : array('jpg','jpeg','png','gif','webp','pdf','doc','docx','zip','txt');
    }

    public function upload($file)
    {
        $this->error = '';
        if (!isset($file['error']) || is_array($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $this->error = '文件上传失败';
            return false;
        }
        if ($file['size'] > $this->maxSize) {
            $this->error = '文件超过' . round($this->maxSize / 1048576) . 'MB';
            return false;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExt, true)) {
            $this->error = '不允许的类型：' . $ext;
            return false;
        }
        if (in_array($ext, array('jpg','jpeg','png','gif','webp'), true) && @getimagesize($file['tmp_name']) === false) {
            $this->error = '非法图片文件';
            return false;
        }
        if (!is_dir($this->saveDir) && !mkdir($this->saveDir, 0777, true)) {
            $this->error = '目录创建失败';
            return false;
        }
        $newName = date('YmdHis') . '_' . mt_rand(1000, 9999) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $this->saveDir . '/' . $newName)) {
            $this->error = '保存失败';
            return false;
        }
        return $newName;
    }

    public function getError()
    {
        return $this->error;
    }
}