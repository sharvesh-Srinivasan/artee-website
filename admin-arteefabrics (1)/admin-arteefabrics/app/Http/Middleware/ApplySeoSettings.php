<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Models\Seo; // ✅ Built-in SEO model
use App\Models\SeoSetting;       // ✅ Your dynamic settings model

class ApplySeoSettings
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = SeoSetting::first();

        if ($settings) {
            // Update the dynamic SEO values in `seo_settings` table
            $seo = Seo::firstOrCreate([]);

            $seo->meta_title       = $settings->meta_title;
            $seo->meta_description = $settings->meta_description;
            $seo->meta_keywords    = $settings->meta_keywords;

            // Optional: Add verification tags dynamically
            $meta = [];

            if ($settings->google_verification) {
                $meta[] = [
                    'name'    => 'google-site-verification',
                    'content' => $settings->google_verification,
                ];
            }

            if ($settings->bing_verification) {
                $meta[] = [
                    'name'    => 'msvalidate.01',
                    'content' => $settings->bing_verification,
                ];
            }

            if ($settings->yandex_verification) {
                $meta[] = [
                    'name'    => 'yandex-verification',
                    'content' => $settings->yandex_verification,
                ];
            }

            $seo->meta = $meta; // 🔥 Will be rendered in @seo
            $seo->save();
        }

        return $next($request);
    }
}
