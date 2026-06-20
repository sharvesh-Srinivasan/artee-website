<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Get all settings
     */
    public function index()
    {
        // Cache settings for 30 minutes
        $settings = Cache::remember('settings:all', 1800, function () {
            return Setting::all()->pluck('option_value', 'option_name');
        });
        
        return response()->json($settings);
    }

    /**
     * Get a specific setting by key
     */
    public function show($key)
    {
        $value = Setting::get($key);

        if ($value === null) {
            return response()->json(['error' => 'Setting not found'], 404);
        }

        return response()->json([
            'option_name' => $key,
            'option_value' => $value
        ]);
    }

    /**
     * Get settings by group/prefix
     */
    public function group($prefix)
    {
        $settings = Setting::where('option_name', 'like', $prefix . '%')
            ->get()
            ->pluck('option_value', 'option_name');

        if ($settings->isEmpty()) {
            return response()->json(['error' => 'No settings found for this group'], 404);
        }

        // Format based on group type
        switch ($prefix) {
            case 'about':
                return $this->formatAboutSettings($settings);
            case 'terms':
                return $this->formatTermsSettings($settings);
            case 'testimonials':
                return $this->formatTestimonialsSettings($settings);
            case 'brands':
                return $this->formatBrandsSettings($settings);
            case 'team':
                return $this->formatTeamSettings($settings);
            case 'features':
                return $this->formatFeaturesSettings($settings);
            case 'contact':
                return $this->formatContactSettings($settings);
            case 'header':
                return $this->formatHeaderSettings($settings);
            case 'footer':
                return $this->formatFooterSettings($settings);
            case 'seo':
                return $this->formatSeoSettings($settings);
            default:
                return response()->json($settings);
        }
    }

    private function formatAboutSettings($settings)
    {
        return response()->json([
            'title' => $settings->get('about_page_title', 'Modave – Offering rare and beautiful items worldwide'),
            'image_url' => $settings->get('about_image_url', '/images/banner/about-us.jpg'),
            'sections' => [
                [
                    'id' => 'introduction',
                    'title' => 'Introduction',
                    'content' => $settings->get('about_section_1_content', '')
                ],
                [
                    'id' => 'our-vision',
                    'title' => 'Our Vision',
                    'content' => $settings->get('about_section_2_content', '')
                ],
                [
                    'id' => 'what-sets-us-apart',
                    'title' => 'What Sets Us Apart',
                    'content' => $settings->get('about_section_3_content', '')
                ],
                [
                    'id' => 'our-commitment',
                    'title' => 'Our Commitment',
                    'content' => $settings->get('about_section_4_content', '')
                ]
            ]
        ]);
    }

    private function formatTermsSettings($settings)
    {
        return response()->json([
            'sections' => [
                [
                    'id' => 'terms',
                    'title' => '1. Terms',
                    'content' => $settings->get('terms_section_1_content', '')
                ],
                [
                    'id' => 'limitations',
                    'title' => '2. Limitations',
                    'content' => $settings->get('terms_section_2_content', '')
                ],
                [
                    'id' => 'revisions-and-errata',
                    'title' => '3. Revisions and errata',
                    'content' => $settings->get('terms_section_3_content', '')
                ],
                [
                    'id' => 'site-terms',
                    'title' => '4. Site terms of use modifications',
                    'content' => $settings->get('terms_section_4_content', '')
                ],
                [
                    'id' => 'risks',
                    'title' => '5. Risks',
                    'content' => $settings->get('terms_section_5_content', '')
                ]
            ]
        ]);
    }

    private function formatTestimonialsSettings($settings)
    {
        $testimonials = json_decode($settings->get('testimonials_items', '[]'), true) ?: [];

        // Filter enabled testimonials and sort by order
        $enabledTestimonials = collect($testimonials)
            ->filter(function ($item) {
                return isset($item['enabled']) && $item['enabled'];
            })
            ->sortBy('order')
            ->values()
            ->toArray();

        return response()->json([
            'section_title' => $settings->get('testimonials_section_title', 'Customer Review'),
            'section_enabled' => (bool) $settings->get('testimonials_section_enabled', true),
            'testimonials' => $enabledTestimonials
        ]);
    }

    private function formatBrandsSettings($settings)
    {
        $brands = json_decode($settings->get('brands_items', '[]'), true) ?: [];

        // Filter enabled brands and sort by order
        $enabledBrands = collect($brands)
            ->filter(function ($item) {
                return isset($item['enabled']) && $item['enabled'];
            })
            ->sortBy('order')
            ->values()
            ->toArray();

        return response()->json([
            'section_enabled' => (bool) $settings->get('brands_section_enabled', true),
            'brands' => $enabledBrands
        ]);
    }

    private function formatTeamSettings($settings)
    {
        $teamMembers = json_decode($settings->get('team_items', '[]'), true) ?: [];

        // Filter enabled team members and sort by order
        $enabledTeamMembers = collect($teamMembers)
            ->filter(function ($item) {
                return isset($item['enabled']) && $item['enabled'];
            })
            ->sortBy('order')
            ->values()
            ->toArray();

        return response()->json([
            'section_title' => $settings->get('team_section_title', 'Meet Our Teams'),
            'section_subtitle' => $settings->get('team_section_subtitle', 'Discover exceptional experiences through testimonials from our satisfied customers.'),
            'section_enabled' => (bool) $settings->get('team_section_enabled', true),
            'team_members' => $enabledTeamMembers
        ]);
    }

    private function formatFeaturesSettings($settings)
    {
        $features = json_decode($settings->get('features_items', '[]'), true) ?: [];

        // Filter enabled features and sort by order
        $enabledFeatures = collect($features)
            ->filter(function ($item) {
                return isset($item['enabled']) && $item['enabled'];
            })
            ->sortBy('order')
            ->values()
            ->toArray();

        return response()->json([
            'section_enabled' => (bool) $settings->get('features_section_enabled', true),
            'features' => $enabledFeatures
        ]);
    }

    private function formatContactSettings($settings)
    {
        return response()->json([
            'heading' => $settings->get('contact_heading', 'Contact Us'),
            'subheading' => $settings->get('contact_subheading', 'Get in Touch'),
            'description' => $settings->get('contact_description', 'We would love to hear from you.'),
            'contact_info' => [
                'email' => $settings->get('contact_email', ''),
                'phone' => $settings->get('contact_phone', ''),
                'address' => $settings->get('contact_address', '')
            ],
            'operating_hours' => [
                'weekdays' => $settings->get('contact_hours_weekdays', 'Monday - Friday: 9:00 AM - 6:00 PM'),
                'weekends' => $settings->get('contact_hours_weekends', 'Saturday - Sunday: 10:00 AM - 4:00 PM')
            ],
            'form_config' => [
                'title' => $settings->get('contact_form_title', 'Send us a message'),
                'name_placeholder' => $settings->get('contact_form_name_placeholder', 'Your Name'),
                'email_placeholder' => $settings->get('contact_form_email_placeholder', 'Your Email'),
                'message_placeholder' => $settings->get('contact_form_message_placeholder', 'Your Message'),
                'submit_button' => $settings->get('contact_form_submit_button', 'Send Message'),
                'success_message' => $settings->get('contact_form_success_message', 'Message sent successfully!'),
                'error_message' => $settings->get('contact_form_error_message', 'Failed to send message. Please try again.')
            ],
            'emailjs' => [
                'service_id' => $settings->get('contact_emailjs_service_id', ''),
                'template_id' => $settings->get('contact_emailjs_template_id', ''),
                'public_key' => $settings->get('contact_emailjs_public_key', '')
            ],
            'map' => [
                'iframe_src' => $settings->get('contact_map_iframe_src', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.712380803123!2d-74.00594108459235!3d40.712775279328264!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a3168ef8b1f%3A0xe28a875ee38c8ed1!2sNew+York%2C+NY%2C+USA!5e0!3m2!1sen!2s!4v1617203294845!5m2!1sen!2s'),
                'enabled' => (bool) $settings->get('contact_map_enabled', true)
            ]
        ]);
    }

    private function formatHeaderSettings($settings)
    {
        return response()->json([
            'header_code' => $settings->get('header_code', ''),
            'meta_tags' => [
                'title' => $settings->get('meta_title', ''),
                'description' => $settings->get('meta_description', ''),
                'keywords' => $settings->get('meta_keywords', ''),
                'author' => $settings->get('meta_author', ''),
                'robots' => $settings->get('meta_robots', 'index,follow'),
                'canonical' => $settings->get('canonical_url', ''),
                'og_title' => $settings->get('og_title', ''),
                'og_description' => $settings->get('og_description', ''),
                'og_image' => $settings->get('og_image', ''),
                'twitter_card' => $settings->get('twitter_card', 'summary'),
                'twitter_title' => $settings->get('twitter_title', ''),
                'twitter_description' => $settings->get('twitter_description', ''),
                'twitter_image' => $settings->get('twitter_image', '')
            ],
            'verification_codes' => [
                'google' => $settings->get('google_verification', ''),
                'bing' => $settings->get('bing_verification', ''),
                'yandex' => $settings->get('yandex_verification', ''),
                'baidu' => $settings->get('baidu_verification', '')
            ]
        ]);
    }

    private function formatFooterSettings($settings)
    {
        return response()->json([
            'footer_code' => $settings->get('footer_code', ''),
            'analytics' => [
                'google_analytics_id' => $settings->get('google_analytics_id', ''),
                'google_tag_manager_id' => $settings->get('google_tag_manager_id', ''),
                'facebook_pixel_id' => $settings->get('facebook_pixel_id', ''),
                'hotjar_id' => $settings->get('hotjar_id', ''),
                'mixpanel_token' => $settings->get('mixpanel_token', '')
            ],
            'chat_widgets' => [
                'intercom_app_id' => $settings->get('intercom_app_id', ''),
                'zendesk_widget_key' => $settings->get('zendesk_widget_key', ''),
                'tawk_widget_id' => $settings->get('tawk_widget_id', ''),
                'crisp_website_id' => $settings->get('crisp_website_id', '')
            ],
            'tracking_scripts' => [
                'custom_tracking_code' => $settings->get('custom_tracking_code', ''),
                'conversion_tracking_code' => $settings->get('conversion_tracking_code', '')
            ]
        ]);
    }

    private function formatSeoSettings($settings)
    {
        return response()->json([
            'header_code' => $settings->get('header_code', ''),
            'footer_code' => $settings->get('footer_code', ''),
            'robots_txt' => $settings->get('robots_txt', ''),
            'htaccess' => $settings->get('htaccess', ''),
            'verification_codes' => [
                'google' => $settings->get('google_verification', ''),
                'bing' => $settings->get('bing_verification', ''),
                'yandex' => $settings->get('yandex_verification', ''),
                'baidu' => $settings->get('baidu_verification', '')
            ],
            'company_info' => $settings->get('company_info', ''),
            'personal_info' => $settings->get('personal_info', '')
        ]);
    }

    /**
     * Update settings via API
     */
    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable'
        ]);

        foreach ($request->settings as $key => $value) {
            Setting::set($key, $value);
        }

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully',
            'updated_settings' => $request->settings
        ]);
    }

    /**
     * Update header code specifically
     */
    public function updateHeaderCode(Request $request)
    {
        $request->validate([
            'header_code' => 'nullable|string'
        ]);

        Setting::set('header_code', $request->input('header_code', ''));

        return response()->json([
            'success' => true,
            'message' => 'Header code updated successfully',
            'header_code' => $request->input('header_code', '')
        ]);
    }

    /**
     * Update footer code specifically
     */
    public function updateFooterCode(Request $request)
    {
        $request->validate([
            'footer_code' => 'nullable|string'
        ]);

        Setting::set('footer_code', $request->input('footer_code', ''));

        return response()->json([
            'success' => true,
            'message' => 'Footer code updated successfully',
            'footer_code' => $request->input('footer_code', '')
        ]);
    }
}