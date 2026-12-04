<?php

declare(strict_types=1);

namespace Rapira\Laravel\Tests\Unit;

use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Rapira\Laravel\Internal\ErrorReporter;
use Testo\Assert;
use Testo\Test;

#[Test]
final class ErrorReporterTest
{
    public function debugFollowsTheApplicationConfig(): void
    {
        $app = new Application('/app');
        $app->instance('config', new Repository(['app' => ['debug' => true]]));

        Assert::true((new ErrorReporter($app))->debug());
    }

    public function debugIsOffWhenTheConfigCannotBeRead(): void
    {
        Assert::false((new ErrorReporter(new Application('/app')))->debug());
    }
}
