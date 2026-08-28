<?php

declare (strict_types=1);
namespace CrowdSec\Vendor\CrowdSec\RemediationEngine\Tests;

use CrowdSec\Vendor\CrowdSec\RemediationEngine\CacheStorage\AbstractCache;
use CrowdSec\Vendor\CrowdSec\RemediationEngine\Constants as RemConstants;
/**
 * Every constant for testing.
 *
 * @author    CrowdSec team
 *
 * @see      https://crowdsec.net CrowdSec Official Website
 *
 * @copyright Copyright (c) 2022+ CrowdSec
 * @license   MIT License
 */
class Constants
{
    public const IP_RANGE = '24';
    public const IP_V4 = '1.2.3.4';
    public const IP_V4_2 = '5.6.7.8';
    public const IP_V4_3 = '9.10.11.12';
    public const IP_V4_4 = '12.13.14.15';
    public const IP_V4_5 = '16.17.18.19';
    public const IP_V4_2_CACHE_KEY = RemConstants::SCOPE_IP . AbstractCache::SEP . self::IP_V4_2;
    public const ALLOW_LIST = <<<EOT
{"description": "Allow 1.2.3.4 and 5", "scope": "ip", "value": "1.2.3.4", "created_at": "2025-03-28T15:00:30.977000+00:00"}
{"description": "Allow 1.2.3.4 and 5", "scope": "ip", "value": "1.2.3.5", "created_at": "2025-03-28T15:00:30.977000+00:00", "expiration": "2035-04-27T21:59:59.999000+00:00"}
EOT;
    /*
     * 66051 = intdiv(ip2long(IP_V4),256)
     */
    public const IP_V4_BUCKET_CACHE_KEY = AbstractCache::IPV4_BUCKET_KEY . AbstractCache::SEP . '66051';
    public const IP_V4_CACHE_KEY = RemConstants::SCOPE_IP . AbstractCache::SEP . self::IP_V4;
    public const IP_V4_3_CACHE_KEY = RemConstants::SCOPE_IP . AbstractCache::SEP . self::IP_V4_3;
    public const IP_V4_RANGE_CACHE_KEY = RemConstants::SCOPE_RANGE . AbstractCache::SEP . self::IP_V4 . AbstractCache::SEP . self::IP_RANGE;
    public const IP_V6 = '2001:0db8:85a3:0000:0000:8a2e:0370:7334';
    public const IP_V6_CACHE_KEY = '2001_0db8_85a3_0000_0000_8a2e_0370_7334';
    public const TMP_DIR = '/tmp';
    public const IP_JAPAN = '210.249.74.42';
    public const IP_FRANCE = '78.119.253.85';
    public const CACHE_DURATION = 100;
    /**
     * @var string The user agent suffix used to send request to CAPI
     */
    public const USER_AGENT_SUFFIX = 'PHPCAPITEST';
    /**
     * @var string The machine id prefix used to send request to CAPI
     */
    public const MACHINE_ID_PREFIX = 'capiclienttest';
}
