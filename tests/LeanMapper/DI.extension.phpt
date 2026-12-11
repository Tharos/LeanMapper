<?php

declare(strict_types=1);

use Nette\Configurator;
use Nette\Utils\Random;

require_once __DIR__ . '/../bootstrap.php';

define('TEMP_DIR', Tests::getTempDirectory());

$configurator = new Configurator;
$configurator->setTempDirectory(TEMP_DIR);
$configurator->addParameters(['container' => ['class' => 'SystemContainer_' . Random::generate()]]);
$configurator->addConfig(__DIR__ . '/DI.extension.1.neon');

/** @var \Nette\DI\Container $container */
$container = $configurator->createContainer();
\Tester\Assert::true($container instanceof \Nette\DI\Container);

$mapper = $container->getByType(LeanMapper\DefaultMapper::class);
\Tester\Assert::true($mapper instanceof LeanMapper\DefaultMapper);
$mapper = $container->getService('LeanMapper.mapper');
\Tester\Assert::true($mapper instanceof LeanMapper\DefaultMapper);

/********************************************************/
// service overriding
/********************************************************/

class MyMapper extends \LeanMapper\DefaultMapper
{

}

$configurator = new Configurator;
$configurator->setTempDirectory(TEMP_DIR);
$configurator->addParameters(['container' => ['class' => 'SystemContainer_' . Random::generate()]]);
$configurator->addConfig(__DIR__ . '/DI.extension.2.neon');

/** @var \Nette\DI\Container $container */
$container = $configurator->createContainer();

$mapper = $container->getByType(LeanMapper\DefaultMapper::class);
\Tester\Assert::true($mapper instanceof MyMapper);
$mapper = $container->getByType('MyMapper');
\Tester\Assert::true($mapper instanceof MyMapper);
$mapper = $container->getService('LeanMapper.mapper');
\Tester\Assert::true($mapper instanceof LeanMapper\DefaultMapper);
$mapper = $container->getService('LeanMapper.mapper');
\Tester\Assert::true($mapper instanceof MyMapper);


/// debug mode + FileLogger
$configurator = new Configurator;
$configurator->setTempDirectory(TEMP_DIR);
$configurator->setDebugMode(true);
$configurator->addParameters([
    'container' => ['class' => 'SystemContainer_' . Random::generate()],
]);
$configurator->addConfig(__DIR__ . '/DI.extension.3.neon');

/** @var \Nette\DI\Container $container */
$container = $configurator->createContainer();
\Tester\Assert::true($container instanceof \Nette\DI\Container);

$connection = $container->getService('LeanMapper.connection');
$panel = $container->getService('LeanMapper.panel');
$onEvent = $connection->onEvent;
\Tester\Assert::count(2, $onEvent);
// Dibi < 5.1 registers [$panel, 'logEvent'], Dibi >= 5.1 registers $panel->logEvent(...)
if ($onEvent[0] instanceof \Closure) {
    \Tester\Assert::same($panel, (new \ReflectionFunction($onEvent[0]))->getClosureThis());
} else {
    \Tester\Assert::same([$panel, 'logEvent'], $onEvent[0]);
}
\Tester\Assert::same([$container->getService('LeanMapper.fileLogger'), 'logEvent'], $onEvent[1]);
