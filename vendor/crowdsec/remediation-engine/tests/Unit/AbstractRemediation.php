<?php

declare (strict_types=1);
namespace CrowdSec\Vendor\CrowdSec\RemediationEngine\Tests\Unit;

/**
 * Abstract class for remediation test.
 *
 * @author    CrowdSec team
 *
 * @see      https://crowdsec.net CrowdSec Official Website
 *
 * @copyright Copyright (c) 2022+ CrowdSec
 * @license   MIT License
 */
use CrowdSec\Vendor\PHPUnit\Framework\MockObject\MockObject;
use CrowdSec\Vendor\PHPUnit\Framework\TestCase;
use CrowdSec\Vendor\Psr\Log\LoggerInterface;
abstract class AbstractRemediation extends TestCase
{
    protected function getCacheMock(string $type, array $configs, ?LoggerInterface $logger = null, array $methods = []): MockObject
    {
        switch ($type) {
            case 'PhpFilesAdapterWithTags':
            case 'PhpFilesAdapter':
                $class = 'CrowdSec\Vendor\CrowdSec\RemediationEngine\CacheStorage\PhpFiles';
                break;
            case 'RedisAdapterWithTags':
            case 'RedisAdapter':
                $class = 'CrowdSec\Vendor\CrowdSec\RemediationEngine\CacheStorage\Redis';
                break;
            case 'MemcachedAdapter':
                $class = 'CrowdSec\Vendor\CrowdSec\RemediationEngine\CacheStorage\Memcached';
                break;
            default:
                throw new \Exception('Unknown $type:' . $type);
        }
        return $this->getMockBuilder($class)->setConstructorArgs(['configs' => $configs, 'logger' => $logger])->onlyMethods($methods)->getMock();
    }
    protected function getWatcherMock()
    {
        return $this->getMockBuilder('CrowdSec\Vendor\CrowdSec\CapiClient\Watcher')->disableOriginalConstructor()->onlyMethods(['getStreamDecisions', 'getCapiHandler'])->getMock();
    }
    protected function getBouncerMock()
    {
        return $this->getMockBuilder('CrowdSec\Vendor\CrowdSec\LapiClient\Bouncer')->disableOriginalConstructor()->onlyMethods(['getStreamDecisions', 'getFilteredDecisions', 'getAppSecDecision', 'pushUsageMetrics'])->getMock();
    }
    protected function getMaxmindReaderMock(array $methods = [])
    {
        return $this->getMockBuilder('CrowdSec\Vendor\GeoIp2\Database\Reader')->disableOriginalConstructor()->onlyMethods($methods)->getMock();
    }
}
