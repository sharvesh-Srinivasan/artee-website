<?php
// app/Observers/RouteObserver.php

namespace App\Observers;

use App\Models\Route;
use App\Models\RouteRedirect;
use App\Jobs\RegenerateSitemap;

class RouteObserver
{
    public function created(Route $route)
    {
        $this->regenerateSitemap();
    }

    public function updated(Route $route)
    {
        // If URL changed, create redirect
        if ($route->isDirty('public_url')) {
            RouteRedirect::create([
                'route_id' => $route->id,
                'old_url' => $route->getOriginal('public_url'),
                'new_url' => $route->public_url,
                'status_code' => 301,
            ]);
        }
        
        $this->regenerateSitemap();
    }

    public function deleted(Route $route)
    {
        $this->regenerateSitemap();
    }

    protected function regenerateSitemap()
    {
        // Dispatch job to regenerate sitemap (non-blocking)
        RegenerateSitemap::dispatch()->delay(now()->addSeconds(30));
    }
}