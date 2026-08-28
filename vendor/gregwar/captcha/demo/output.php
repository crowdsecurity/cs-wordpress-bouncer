<?php

namespace CrowdSec\Vendor;

require_once __DIR__ . '/../vendor/autoload.php';
use CrowdSec\Vendor\Gregwar\Captcha\CaptchaBuilder;
\header('Content-type: image/jpeg');
CaptchaBuilder::create()->build()->output();
