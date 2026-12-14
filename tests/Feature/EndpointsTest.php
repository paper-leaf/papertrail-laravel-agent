<?php

namespace PaperLeaf\PaperTrailAgent\Tests\Feature;

use PaperLeaf\PaperTrailAgent\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class EndpointsTest extends TestCase
{
    #[Test]
    public function status_confirms_the_connection(): void
    {
        $this->agentGet('status')->assertExactJson([
            'status' => 'ok',
            'agent' => 'papertrail-laravel',
        ]);
    }

    #[Test]
    public function overview_describes_the_site(): void
    {
        $this->agentGet('overview')->assertExactJson([
            'agent' => 'papertrail-laravel',
            'site' => ['name' => 'Acme Site', 'type' => 'laravel'],
            'runtime' => ['php' => ['version' => 'v' . PHP_VERSION]],
            'platform' => ['name' => 'laravel/framework', 'version' => 'v12.10.0'],
            // Only frameworks that are installed; filament and statamic are not.
            'frameworks' => [
                ['name' => 'livewire/livewire', 'version' => 'v3.6.2'],
            ],
        ]);
    }

    #[Test]
    public function dependencies_lists_direct_requirements_including_dev(): void
    {
        $this->agentGet('dependencies')->assertExactJson([
            'type' => 'composer-packages',
            'packages' => [
                ['name' => 'laravel/framework', 'version' => 'v12.10.0'],
                ['name' => 'livewire/livewire', 'version' => 'v3.6.2'],
                ['name' => 'phpunit/phpunit', 'version' => '11.5.3'],
                // Versions stay strings; "2.0" must not become the number 2.
                ['name' => 'acme/both', 'version' => '2.0'],
            ],
        ]);
    }

    #[Test]
    public function dependencies_excludes_transitive_packages(): void
    {
        $this->agentGet('dependencies')->assertJsonMissing(['name' => 'symfony/console']);
    }
}
