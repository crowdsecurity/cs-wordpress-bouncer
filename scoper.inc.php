<?php

declare(strict_types=1);

/** @var Symfony\Component\Finder\Finder $finder */
$finder = Isolated\Symfony\Component\Finder\Finder::class;

return [
	'prefix' => 'CrowdSec\\Vendor',
	'php-version' => '7.2',
	'finders' => [
		$finder::create()
			->files()
			->ignoreVCS(true)
			->notName('/LICENSE|.*\\.md|.*\\.dist|Makefile|composer\\.json|composer\\.lock/')
			->exclude([
				'doc',
				'test',
				'test_old',
				'tests',
				'Tests',
				'vendor-bin',
			])
			->in('vendor'),
	],
	'exclude-namespaces' => [
		'Symfony\Polyfill',
	],
	'exclude-files' => [
		'vendor/symfony/polyfill-ctype/bootstrap.php',
		'vendor/symfony/polyfill-ctype/bootstrap80.php',
		'vendor/symfony/polyfill-mbstring/bootstrap.php',
		'vendor/symfony/polyfill-mbstring/bootstrap80.php',
		'vendor/symfony/polyfill-php73/bootstrap.php',
		'vendor/symfony/polyfill-php80/bootstrap.php',
		'vendor/symfony/polyfill-php81/bootstrap.php',
		'vendor/symfony/polyfill-uuid/bootstrap.php',
		'vendor/symfony/polyfill-uuid/bootstrap80.php',
		'vendor/symfony/deprecation-contracts/function.php',
	],
	'expose-global-functions' => true,
	'expose-global-constants' => true,
	'patchers' => [
		static function (string $filePath, string $prefix, string $contents): string {
			if (str_contains($filePath, 'crowdsec/common/src/Logger/')) {
				$contents = str_replace(
					"'Monolog\\Level::",
					"'{$prefix}\\Monolog\\Level::",
					$contents
				);
			}

			// php-scoper leaves this unprefixed: same class name (Reader) plus
			// GeoIp2\Record\MaxMind colliding with the MaxMind namespace.
			if (str_contains($filePath, 'geoip2/geoip2/src/Database/Reader.php')) {
				$contents = str_replace(
					'use MaxMind\\Db\\Reader as DbReader;',
					"use {$prefix}\\MaxMind\\Db\\Reader as DbReader;",
					$contents
				);
			}

			// php-scoper prefixes GeoIP2's camelCase→snake_case replacement
			// ('\_\1' → 'Prefix\_\1'), so isoCode never maps to iso_code.
			if (str_contains($filePath, 'geoip2/geoip2/src/Record/AbstractRecord.php')) {
				$contents = str_replace(
					"preg_replace('/([A-Z])/', '{$prefix}\\\_\\1', \$attr)",
					"preg_replace('/([A-Z])/', '_\$1', \$attr)",
					$contents
				);
			}

			return $contents;
		},
	],
];
