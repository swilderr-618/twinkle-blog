<?php
require_once __DIR__ . '/user_lib/UserCode.php';
$vc = new UserCode(120, 40, 4);
$vc->output('user_verify');