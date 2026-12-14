<?php

namespace PaperLeaf\PaperTrailAgent\Tests\Feature;

use PaperLeaf\PaperTrailAgent\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class RouteConfigurationTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('papertrail-agent.route.group_name', 'custom');
        $app['config']->set('papertrail-agent.route.api_version', 'v9');
        $app['config']->set('papertrail-agent.route.prefix', 'agent');
    }

    #[Test]
    public function the_route_prefix_comes_from_config(): void
    {
        $this->getJson('/custom/v9/agent/status', ['PaperTrail-Token' => self::TOKEN])->assertOk();
        $this->agentGet('status')->assertNotFound();
    }
}
