<?php
class AdminCode
{
    private $width;
    private $height;
    private $length;

    public function __construct($w = 120, $h = 40, $len = 4)
    {
        $this->width = $w;
        $this->height = $h;
        $this->length = $len;
    }

    private function startAdminSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('BLOG_ADMIN_SESSION');
            session_start();
        }
    }

    public function output($sessionKey = 'admin_verify')
    {
        $this->startAdminSession();
        $chars = '23456789abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $this->length; $i++) {
            $code .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        $_SESSION[$sessionKey] = strtolower($code);

        $img = imagecreatetruecolor($this->width, $this->height);
        $bg = imagecolorallocate($img, 246, 248, 250);
        imagefilledrectangle($img, 0, 0, $this->width, $this->height, $bg);

        for ($i = 0; $i < 6; $i++) {
            $c = imagecolorallocate($img, mt_rand(160,220), mt_rand(160,220), mt_rand(160,220));
            imageline($img, mt_rand(0,$this->width), mt_rand(0,$this->height), mt_rand(0,$this->width), mt_rand(0,$this->height), $c);
        }
        for ($i = 0; $i < 120; $i++) {
            $c = imagecolorallocate($img, mt_rand(150,220), mt_rand(150,220), mt_rand(150,220));
            imagesetpixel($img, mt_rand(0,$this->width-1), mt_rand(0,$this->height-1), $c);
        }
        $step = (int)floor($this->width / $this->length);
        for ($i = 0; $i < $this->length; $i++) {
            $c = imagecolorallocate($img, mt_rand(0,110), mt_rand(0,110), mt_rand(0,130));
            imagestring($img, 5, $step * $i + mt_rand(6, 14), mt_rand(10, 18), $code[$i], $c);
        }
        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        imagepng($img);
        imagedestroy($img);
    }

    public static function verify($input, $sessionKey = 'admin_verify')
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('BLOG_ADMIN_SESSION');
            session_start();
        }
        $input = strtolower(trim((string)$input));
        $stored = isset($_SESSION[$sessionKey]) ? $_SESSION[$sessionKey] : '';
        unset($_SESSION[$sessionKey]);
        return $stored !== '' && $stored === $input;
    }
}