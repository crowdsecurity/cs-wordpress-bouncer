<?php

namespace CrowdSec\Vendor;

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
if (\PHP_VERSION_ID < 70300) {
    class JsonException extends \Exception
    {
    }
    \class_alias('CrowdSec\Vendor\JsonException', 'JsonException', \false);
}
