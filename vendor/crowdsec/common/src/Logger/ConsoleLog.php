<?php

declare (strict_types=1);
namespace CrowdSec\Vendor\CrowdSec\Common\Logger;

use CrowdSec\Vendor\Monolog\Formatter\LineFormatter;
use CrowdSec\Vendor\Monolog\Handler\StreamHandler;
use CrowdSec\Vendor\Monolog\Logger;
/**
 * A Monolog logger implementation to print log in terminal.
 *
 * @author    CrowdSec team
 *
 * @see      https://crowdsec.net CrowdSec Official Website
 *
 * @copyright Copyright (c) 2022+ CrowdSec
 * @license   MIT License
 */
class ConsoleLog extends AbstractLog
{
    /**
     * @var string The logger name
     */
    public const LOGGER_NAME = 'common-console-logger';
    public function __construct(array $configs = [], string $name = self::LOGGER_NAME)
    {
        parent::__construct($configs, $name);
        $levelFallback = Logger::API >= 3 ? constant('CrowdSec\Vendor\Monolog\Level::Debug')->value : AbstractLog::DEBUG;
        $level = $configs['level'] ?? $levelFallback;
        $handler = new StreamHandler('php://stdout', $level);
        $handler->setFormatter(new LineFormatter($this->format));
        $this->getMonologLogger()->pushHandler($handler);
    }
}
