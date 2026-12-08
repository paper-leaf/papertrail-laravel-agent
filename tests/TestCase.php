<?php

namespace PaperLeaf\PaperTrailAgent\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use PaperLeaf\PaperTrailAgent\Providers\PaperTrailAgentServiceProvider;
use PaperLeaf\PaperTrailAgent\Services\PackagesService;

abstract class TestCase extends Orchestra
{
    protected const TOKEN = 'test-token-1234567890';

    protected function getPackageProviders($app): array
    {
        return [PaperTrailAgentServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.name', 'Acme Site');
        $app['config']->set('papertrail-agent.connection.token', self::TOKEN);
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Read packages from a fake application instead of Testbench's skeleton.
        $this->app->instance(PackagesService::class, new PackagesService(self::fixturePath()));
    }

    protected static function fixturePath(): string
    {
        return __DIR__ . '/Fixtures/app';
    }

    protected function agentGet(string $path, ?string $token = self::TOKEN)
    {
        $headers = $token === null ? [] : ['PaperTrail-Token' => $token];

        return $this->getJson('/api/v1/papertrail/agent/' . ltrim($path, '/'), $headers);
    }
}
