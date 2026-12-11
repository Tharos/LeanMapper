<?php

declare(strict_types=1);

use Nette\Configurator;
use Nette\Utils\Random;
use Tester\Assert;

require_once __DIR__ . '/../bootstrap.php';

// the extension only indexes classes via RobotLoader and checks them by class_exists(),
// loading them is the job of application's autoloader
require_once __DIR__ . '/DI.extension.scanDirs/AuthorRepository.php';
require_once __DIR__ . '/DI.extension.scanDirs/BaseRepository.php';
require_once __DIR__ . '/DI.extension.scanDirs/NotRepository.php';

$configurator = new Configurator;
$configurator->setTempDirectory(Tests::getTempDirectory());
$configurator->addParameters(['container' => ['class' => 'SystemContainer_' . Random::generate()]]);
$configurator->addConfig(__DIR__ . '/DI.extension.1.neon');
$configurator->addConfig(['LeanMapper' => ['scanDirs' => __DIR__ . '/DI.extension.scanDirs']]);

$container = $configurator->createContainer();
Assert::type(LeanMapper\Tests\ScanDirs\AuthorRepository::class, $container->getService('LeanMapper.table.1'));
Assert::false($container->hasService('LeanMapper.table.2')); // abstract & non-repository classes are skipped
