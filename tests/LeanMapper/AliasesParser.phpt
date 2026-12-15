<?php

declare(strict_types=1);

use LeanMapper\Reflection\AliasesParser;
use Tester\Assert;

require_once __DIR__ . '/../bootstrap.php';

//////////

test('Names without leading backslash', function () {
    $aliases = AliasesParser::parseSource('<?php
        namespace App;
        use DateTime;
        use Foo\Bar;
        use Foo\Lorem as Ipsum;
    ', 'App');

    Assert::same('DateTime', $aliases->translate('DateTime'));
    Assert::same('Foo\Bar', $aliases->translate('Bar'));
    Assert::same('Foo\Lorem', $aliases->translate('Ipsum'));
    Assert::same('App\Unknown', $aliases->translate('Unknown'));
});


test('Names with leading backslash', function () {
    $aliases = AliasesParser::parseSource('<?php
        namespace App;
        use \DateTime;
        use \Foo\Bar;
        use \Foo\Lorem as Ipsum;
        use \Foo\First, \Foo\Second;
    ', 'App');

    Assert::same('DateTime', $aliases->translate('DateTime'));
    Assert::same('Foo\Bar', $aliases->translate('Bar'));
    Assert::same('Foo\Lorem', $aliases->translate('Ipsum'));
    Assert::same('Foo\First', $aliases->translate('First'));
    Assert::same('Foo\Second', $aliases->translate('Second'));
});
