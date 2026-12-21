<?php declare(strict_types = 1);

use Contributte\Tester\Environment;

if (@!include __DIR__ . '/../vendor/autoload.php') {
	echo 'Install Nette Tester using `composer update --dev`';
	exit(1);
}

Environment::setup(__DIR__);

// oro/doctrine-extensions uses deprecated (double) cast in PercentType.php on PHP 8.6
error_reporting(E_ALL & ~E_DEPRECATED);
