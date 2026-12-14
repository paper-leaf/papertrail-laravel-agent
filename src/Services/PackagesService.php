<?php

namespace PaperLeaf\PaperTrailAgent\Services;

use Illuminate\Support\Collection;

/**
 * Reads the host application's Composer metadata.
 *
 * Package data comes from vendor/composer/installed.json; whether a package
 * was required directly (and as a dev dependency or not) comes from the
 * application's own composer.json.
 */
class PackagesService
{
    public const REQUIRE = 'require';
    public const REQUIRE_DEV = 'require-dev';
    public const DEPENDENCY = 'dependency';

    private string $basePath;

    public function __construct(?string $basePath = null)
    {
        $this->basePath = rtrim($basePath ?? base_path(), '/');
    }

    /**
     * Every installed package, as name / version / install_type.
     *
     * install_type is require, require-dev, or dependency (installed only
     * because another package needs it).
     *
     * @return Collection<int, array{name: string, version: ?string, install_type: string}>
     */
    public function packages(): Collection
    {
        $requirements = $this->rootRequirements();

        return $this->installedPackages()
            ->filter(fn ($package) => is_array($package) && isset($package['name']))
            ->map(fn (array $package) => [
                'name' => $package['name'],
                'version' => isset($package['version']) ? (string) $package['version'] : null,
                'install_type' => $requirements->get($package['name'], self::DEPENDENCY),
            ])
            ->values();
    }

    /**
     * Packages the application requires directly, in require or require-dev.
     */
    public function directPackages(): Collection
    {
        return $this->packages()
            ->whereIn('install_type', [self::REQUIRE, self::REQUIRE_DEV])
            ->values();
    }

    /**
     * A single installed package by name, or null if it isn't installed.
     */
    public function find(string $name): ?array
    {
        return $this->packages()->firstWhere('name', $name);
    }

    /**
     * Raw package entries from vendor/composer/installed.json.
     *
     * Composer 2 nests them under "packages"; Composer 1 used a bare list.
     */
    public function installedPackages(): Collection
    {
        $data = $this->readJson($this->basePath . '/vendor/composer/installed.json');

        if (isset($data['packages']) && is_array($data['packages'])) {
            return collect($data['packages']);
        }

        return array_is_list($data) ? collect($data) : collect();
    }

    /**
     * The application's direct requirements: package name => require|require-dev.
     *
     * A package listed in both is reported as require.
     *
     * @return Collection<string, string>
     */
    public function rootRequirements(): Collection
    {
        $composer = $this->readJson($this->basePath . '/composer.json');

        $require = array_fill_keys(array_keys((array) ($composer['require'] ?? [])), self::REQUIRE);
        $requireDev = array_fill_keys(array_keys((array) ($composer['require-dev'] ?? [])), self::REQUIRE_DEV);

        return collect(array_merge($requireDev, $require));
    }

    private function readJson(string $path): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }
}
