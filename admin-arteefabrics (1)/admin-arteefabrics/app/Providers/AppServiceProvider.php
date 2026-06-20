<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Filesystem\FilesystemManager;
use League\Flysystem\Filesystem as Flysystem;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNAdapter;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNClient;
use Illuminate\Pagination\Paginator;
use App\Models\Route;
use App\Observers\RouteObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    public function boot(): void
    {
        Paginator::useBootstrap();
        Route::observe(RouteObserver::class);
        
        // Temporarily disabled for initial setup
        // $bunny = bunnyCDNSettings(); // Your helper function
        
        // Override config dynamically - using defaults for now
        config([
            'filesystems.disks.bunnycdn' => [
                'driver' => 'bunnycdn',
                'storage_zone' => env('BUNNY_STORAGE_ZONE', 'default'),
                'api_key' => env('BUNNY_STORAGE_PASSWORD', 'default'),
                'region' => env('BUNNY_STORAGE_REGION', 'de'),
                'pullzone_url' => env('BUNNY_CDN_URL', ''),
                'throw' => false,
            ]
        ]);

        // Extend BunnyCDN storage
        Storage::extend('bunnycdn', function ($app, $config) {
            $client = new BunnyCDNClient(
                $config['storage_zone'],
                $config['api_key'],
                $config['region'] ?? 'de'
            );

            $adapter = new BunnyCDNAdapter(
                $client,
                $config['pullzone_url'] ?? null
            );

            $flysystem = new Flysystem($adapter);

            return new FilesystemAdapter(
                $flysystem,
                $adapter,
                $config
            );
        });
    }
}
