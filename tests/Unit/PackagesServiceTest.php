<?php

namespace PaperLeaf\PaperTrailAgent\Tests\Unit;

use PaperLeaf\PaperTrailAgent\Services\PackagesService;
use PaperLeaf\PaperTrailAgent\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PackagesServiceTest extends TestCase
{
    private string $tmp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tmp = sys_get_temp_dir() . '/papertrail-agent-' . bin2hex(random_bytes(4));
        mkdir($this->tmp . '/vendor/composer', 0777, true);
    }

    protected function tearDown(): void
    {
        @unlink($this->tmp . '/composer.json');
        @unlink($this->tmp . '/vendor/composer/installed.json');
        @rmdir($this->tmp . '/vendor/composer');
        @rmdir($this->tmp . '/vendor');
        @rmdir($this->tmp);

        parent::tearDown();
    }

    #[Test]
    public function it_labels_each_package_by_why_it_was_installed(): void
    {
        $types = (new PackagesService(self::fixturePath()))
            ->packages()
            ->pluck('install_type', 'name')
            ->all();

        $this->assertSame([
            'laravel/framework' => 'require',
            'livewire/livewire' => 'require',
            'phpunit/phpunit' => 'require-dev',
            'acme/both' => 'require', // in both: require wins
            'symfony/console' => 'dependency',
        ], $types);
    }

    #[Test]
    public function it_finds_a_package_by_name(): void
    {
        $service = new PackagesService(self::fixturePath());

        $this->assertSame('v3.6.2', $service->find('livewire/livewire')['version']);
        $this->assertNull($service->find('filament/filament'));
    }

    #[Test]
    public function it_returns_nothing_when_composer_files_are_missing(): void
    {
        $service = new PackagesService($this->tmp);

        $this->assertCount(0, $service->packages());
        $this->assertCount(0, $service->rootRequirements());
    }

    #[Test]
    public function it_returns_nothing_when_composer_files_are_invalid(): void
    {
        file_put_contents($this->tmp . '/composer.json', '{not json');
        file_put_contents($this->tmp . '/vendor/composer/installed.json', '"a string"');

        $this->assertCount(0, (new PackagesService($this->tmp))->packages());
    }

    #[Test]
    public function it_reads_the_composer_1_installed_format(): void
    {
        file_put_contents($this->tmp . '/vendor/composer/installed.json', json_encode([
            ['name' => 'old/package', 'version' => '1.0.0'],
        ]));

        $this->assertSame(
            [['name' => 'old/package', 'version' => '1.0.0', 'install_type' => 'dependency']],
            (new PackagesService($this->tmp))->packages()->all(),
        );
    }

    #[Test]
    public function it_defaults_to_the_application_base_path(): void
    {
        $this->app->setBasePath(self::fixturePath());

        $this->assertNotNull((new PackagesService())->find('laravel/framework'));
    }
}
