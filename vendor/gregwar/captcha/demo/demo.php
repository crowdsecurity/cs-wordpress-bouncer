<?php

namespace CrowdSec\Vendor;

require_once __DIR__ . '/../vendor/autoload.php';
use CrowdSec\Vendor\Gregwar\Captcha\CaptchaBuilder;
$captcha = new CaptchaBuilder();
$captcha->build()->save('out.jpg');
