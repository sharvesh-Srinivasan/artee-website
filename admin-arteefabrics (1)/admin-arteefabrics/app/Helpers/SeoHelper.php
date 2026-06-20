<?php

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\SEOTools;

if (!function_exists('seo')) {
    function seo()
    {
        return app('seotools');
    }
}

if (!function_exists('seo_render')) {
    function seo_render()
    {
        return SEO::generate();
    }
}