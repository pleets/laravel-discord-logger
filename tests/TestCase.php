<?php

namespace Tests\Pleets\Laravel\DiscordLogger;

use Orchestra\Testbench\TestCase as Orchestra;
use Pleets\Laravel\DiscordLogger\DiscordLoggerServiceProvider;

class TestCase extends Orchestra
{
    public function setUp(): void
    {
        parent::setUp();
        $this->loadConfig();
    }

    protected function getPackageProviders($app): array
    {
        return [
            DiscordLoggerServiceProvider::class,
        ];
    }

    protected function loadConfig(): void
    {
        // config()->set('discord-logger', require __DIR__ . '/../../config/discord-logger.php');
    }
}
