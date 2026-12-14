<?php

namespace PaperLeaf\PaperTrailAgent\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use PaperLeaf\PaperTrailAgent\Services\PackagesService;

class AgentController
{
    public const AGENT_NAME = 'papertrail-laravel';

    /**
     * Packages reported in the overview when installed.
     */
    public const FRAMEWORKS = [
        'filament/filament',
        'livewire/livewire',
        'statamic/cms',
    ];

    public function __construct(private PackagesService $packages)
    {
    }

    /**
     * Allow the connection to be tested
     */
    public function status(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'agent' => self::AGENT_NAME,
        ]);
    }

    /**
     * Send an overview of the entire site
     */
    public function overview(): JsonResponse
    {
        $installed = $this->packages->packages()->keyBy('name');

        $frameworks = collect(self::FRAMEWORKS)
            ->filter(fn (string $name) => $installed->has($name))
            ->map(fn (string $name) => [
                'name' => $name,
                'version' => $installed[$name]['version'],
            ])
            ->values()
            ->all();

        return response()->json([
            'agent' => self::AGENT_NAME,
            'site' => [
                'name' => config('app.name'),
                'type' => 'laravel',
            ],
            'runtime' => [
                'php' => [
                    'version' => Str::start(PHP_VERSION, 'v'),
                ],
            ],
            'platform' => [
                'name' => 'laravel/framework',
                'version' => $installed->get('laravel/framework')['version'] ?? null,
            ],
            'frameworks' => $frameworks,
        ]);
    }

    /**
     * Send a list of all directly required dependencies (packages).
     * Package-to-package dependencies are skipped for now.
     */
    public function dependencies(): JsonResponse
    {
        $packages = $this->packages->directPackages()
            ->map(fn (array $package) => [
                'name' => $package['name'],
                'version' => $package['version'],
            ])
            ->all();

        return response()->json([
            'type' => 'composer-packages',
            'packages' => $packages,
        ]);
    }
}
