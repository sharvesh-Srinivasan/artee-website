<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Product;

class ShortcodeService
{
    /**
     * Process all shortcodes in the content
     */
    public function process($content)
    {
        $shortcodes = [
            'button' => [$this, 'buttonShortcode'],
            'alert' => [$this, 'alertShortcode'],
            'row' => [$this, 'rowShortcode'],
            'col' => [$this, 'colShortcode'],
            'gallery' => [$this, 'galleryShortcode'],
            'featured-products' => [$this, 'featuredProductsShortcode'],
            'latest-posts' => [$this, 'latestPostsShortcode'],
            'testimonial' => [$this, 'testimonialShortcode'],
            'tabs' => [$this, 'tabsShortcode'],
            'tab' => [$this, 'tabShortcode'],
            'accordion' => [$this, 'accordionShortcode'],
            'item' => [$this, 'accordionItemShortcode'],
            'pricing-table' => [$this, 'pricingTableShortcode'],
            'video' => [$this, 'videoShortcode'],
            'audio' => [$this, 'audioShortcode'],
            'map' => [$this, 'mapShortcode'],
        ];

        foreach ($shortcodes as $tag => $callback) {
            $content = $this->processShortcode($content, $tag, $callback);
        }

        return $content;
    }

    /**
     * Process a single shortcode
     */
    protected function processShortcode($content, $tag, $callback)
    {
        $pattern = '/\[' . $tag . '(\s+[^\]]*)?](?:([^\[]*)\[\/' . $tag . '])?/';
        return preg_replace_callback($pattern, function($matches) use ($callback) {
            $attrs = isset($matches[1]) ? $this->parseAttributes($matches[1]) : [];
            $content = isset($matches[2]) ? $matches[2] : null;
            return call_user_func($callback, $attrs, $content);
        }, $content);
    }

    /**
     * Parse shortcode attributes
     */
    protected function parseAttributes($text)
    {
        $attrs = [];
        if (preg_match_all('/(\w+)=["\']([^"\']*)["\']/', trim($text), $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $attrs[$match[1]] = $match[2];
            }
        }
        return $attrs;
    }

    /**
     * Button shortcode handler
     */
    public function buttonShortcode($attrs, $content)
    {
        $url = $attrs['url'] ?? '#';
        $text = $attrs['text'] ?? 'Click Here';
        $class = $attrs['class'] ?? 'btn btn-primary';
        
        return sprintf(
            '<a href="%s" class="%s">%s</a>',
            esc_url($url),
            esc_attr($class),
            esc_html($text)
        );
    }

    /**
     * Alert shortcode handler
     */
    public function alertShortcode($attrs, $content)
    {
        $type = $attrs['type'] ?? 'info';
        $class = 'alert alert-' . esc_attr($type);
        
        return sprintf(
            '<div class="%s" role="alert">%s</div>',
            $class,
            $content
        );
    }

    /**
     * Row shortcode handler
     */
    public function rowShortcode($attrs, $content)
    {
        return '<div class="row">' . $content . '</div>';
    }

    /**
     * Column shortcode handler
     */
    public function colShortcode($attrs, $content)
    {
        $size = $attrs['size'] ?? '12';
        return sprintf('<div class="col-md-%s">%s</div>', esc_attr($size), $content);
    }

    /**
     * Gallery shortcode handler
     */
    public function galleryShortcode($attrs, $content)
    {
        $ids = isset($attrs['ids']) ? explode(',', $attrs['ids']) : [];
        $html = '<div class="gallery row g-4">';
        
        foreach ($ids as $id) {
            $html .= sprintf(
                '<div class="col-md-4"><img src="%s" class="img-fluid rounded" alt="Gallery Image"></div>',
                esc_url(get_media_url($id))
            );
        }
        
        $html .= '</div>';
        return $html;
    }

    /**
     * Featured Products shortcode handler
     */
    public function featuredProductsShortcode($attrs, $content)
    {
        $limit = $attrs['limit'] ?? 4;
        $products = Product::featured()->limit($limit)->get();
        
        $html = '<div class="featured-products row">';
        foreach ($products as $product) {
            $html .= view('components.product-card', ['product' => $product])->render();
        }
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Latest Posts shortcode handler
     */
    public function latestPostsShortcode($attrs, $content)
    {
        $count = $attrs['count'] ?? 3;
        $posts = BlogPost::published()
            ->latest()
            ->limit($count)
            ->get();
        
        $html = '<div class="latest-posts row">';
        foreach ($posts as $post) {
            $html .= view('components.blog-post-card', ['post' => $post])->render();
        }
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Testimonial shortcode handler
     */
    public function testimonialShortcode($attrs, $content)
    {
        $author = $attrs['author'] ?? '';
        return sprintf(
            '<blockquote class="testimonial">
                <p class="mb-0">%s</p>
                <footer class="blockquote-footer mt-2">%s</footer>
            </blockquote>',
            $content,
            esc_html($author)
        );
    }

    /**
     * Tabs shortcode handler
     */
    public function tabsShortcode($attrs, $content)
    {
        static $tabsCount = 0;
        $tabsCount++;
        
        return sprintf(
            '<div class="tabs" id="tabs-%d">
                <ul class="nav nav-tabs" role="tablist">%s</ul>
                <div class="tab-content">%s</div>
            </div>',
            $tabsCount,
            $this->getTabHeaders($content, $tabsCount),
            $this->getTabContent($content, $tabsCount)
        );
    }

    /**
     * Single Tab shortcode handler
     */
    public function tabShortcode($attrs, $content)
    {
        return [
            'title' => $attrs['title'] ?? 'Tab',
            'content' => $content
        ];
    }

    /**
     * Accordion shortcode handler
     */
    public function accordionShortcode($attrs, $content)
    {
        static $accordionCount = 0;
        $accordionCount++;
        
        return sprintf(
            '<div class="accordion" id="accordion-%d">%s</div>',
            $accordionCount,
            $content
        );
    }

    /**
     * Accordion Item shortcode handler
     */
    public function accordionItemShortcode($attrs, $content)
    {
        static $itemCount = 0;
        $itemCount++;
        
        $title = $attrs['title'] ?? 'Item ' . $itemCount;
        
        return sprintf(
            '<div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-%d">
                        %s
                    </button>
                </h2>
                <div id="collapse-%d" class="accordion-collapse collapse">
                    <div class="accordion-body">%s</div>
                </div>
            </div>',
            $itemCount,
            esc_html($title),
            $itemCount,
            $content
        );
    }

    /**
     * Pricing Table shortcode handler
     */
    public function pricingTableShortcode($attrs, $content)
    {
        $price = $attrs['price'] ?? '$0';
        $plan = $attrs['plan'] ?? 'Basic';
        
        return sprintf(
            '<div class="card pricing-table">
                <div class="card-body text-center">
                    <h3 class="card-title">%s</h3>
                    <div class="display-4 my-4">%s</div>
                    <div class="features">%s</div>
                </div>
            </div>',
            esc_html($plan),
            esc_html($price),
            $content
        );
    }

    /**
     * Video shortcode handler
     */
    public function videoShortcode($attrs, $content)
    {
        $url = $attrs['url'] ?? '';
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            $videoId = $this->getYoutubeId($url);
            return sprintf(
                '<div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/%s" allowfullscreen></iframe>
                </div>',
                $videoId
            );
        }
        return sprintf(
            '<video controls class="w-100">
                <source src="%s" type="video/mp4">
                Your browser does not support the video tag.
            </video>',
            esc_url($url)
        );
    }

    /**
     * Audio shortcode handler
     */
    public function audioShortcode($attrs, $content)
    {
        $url = $attrs['url'] ?? '';
        return sprintf(
            '<audio controls class="w-100">
                <source src="%s" type="audio/mpeg">
                Your browser does not support the audio tag.
            </audio>',
            esc_url($url)
        );
    }

    /**
     * Map shortcode handler
     */
    public function mapShortcode($attrs, $content)
    {
        $address = $attrs['address'] ?? '';
        $height = $attrs['height'] ?? '400';
        $encodedAddress = urlencode($address);
        
        return sprintf(
            '<div class="map" style="height: %spx">
                <iframe
                    width="100%%"
                    height="100%%"
                    frameborder="0"
                    style="border:0"
                    src="https://www.google.com/maps/embed/v1/place?key=%s&q=%s"
                    allowfullscreen>
                </iframe>
            </div>',
            esc_attr($height),
            config('services.google.maps_api_key', ''),
            $encodedAddress
        );
    }

    /**
     * Helper function to get YouTube video ID from URL
     */
    protected function getYoutubeId($url)
    {
        $videoId = '';
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            $videoId = $match[1];
        }
        return $videoId;
    }

    /**
     * Helper function to escape URLs
     */
    protected function esc_url($url)
    {
        return filter_var($url, FILTER_SANITIZE_URL);
    }

    /**
     * Helper function to escape HTML attributes
     */
    protected function esc_attr($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Helper function to escape HTML content
     */
    protected function esc_html($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
} 