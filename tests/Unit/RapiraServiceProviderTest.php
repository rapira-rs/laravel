<?php

declare(strict_types=1);

namespace Rapira\Laravel\Tests\Unit;

use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Rapira\Laravel\RapiraServiceProvider;
use Testo\Assert;
use Testo\Lifecycle\AfterTest;
use Testo\Test;

#[Test]
final class RapiraServiceProviderTest
{
    #[AfterTest]
    public function forgetPublishedPaths(): void
    {
        ServiceProvider::$publishes = [];
        ServiceProvider::$publishGroups = [];
    }

    public function entryScriptAndConfigArePublishedUnderTheRapiraTag(): void
    {
        $app = new Application('/app');
        // The worker runner marks the process as not in the console; this suite may run after it.
        $env = $_ENV;
        unset($_ENV['APP_RUNNING_IN_CONSOLE']);
        try {
            (new RapiraServiceProvider($app))->boot();
        } finally {
            $_ENV = $env;
        }

        $stubs = \dirname(__DIR__, 2) . '/stubs';
        Assert::same(ServiceProvider::pathsToPublish(RapiraServiceProvider::class, 'rapira'), [
            $stubs . '/worker.php' => $app->basePath('worker.php'),
            $stubs . '/rapira.toml' => $app->basePath('rapira.toml'),
        ]);
    }
}
