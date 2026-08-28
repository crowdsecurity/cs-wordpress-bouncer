<?php

namespace CrowdSec\Vendor;

require_once __DIR__ . '/../vendor/autoload.php';
use CrowdSec\Vendor\Gregwar\Captcha\CaptchaBuilder;
echo \count(CaptchaBuilder::create()->build()->getFingerprint());
echo "\n";
