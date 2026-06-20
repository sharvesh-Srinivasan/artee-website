<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable',
            'testimonials' => 'nullable|array',
            'testimonials.*' => 'array',
            'brands' => 'nullable|array',
            'brands.*' => 'array',
            'team' => 'nullable|array',
            'team.*' => 'array',
            'features' => 'nullable|array',
            'features.*' => 'array'
        ]);

        // Handle regular settings
        foreach ($request->settings as $name => $value) {
            Setting::set($name, $value);
        }

        // Handle testimonials repeater
        if ($request->has('testimonials')) {
            $testimonials = [];
            foreach ($request->testimonials as $index => $testimonial) {
                if (!empty($testimonial['title']) || !empty($testimonial['author'])) {
                    $testimonials[] = [
                        'id' => $testimonial['id'] ?? $index + 1,
                        'title' => $testimonial['title'] ?? '',
                        'text' => $testimonial['text'] ?? '',
                        'author' => $testimonial['author'] ?? '',
                        'stars' => (int) ($testimonial['stars'] ?? 5),
                        'order' => (int) ($testimonial['order'] ?? $index + 1),
                        'enabled' => isset($testimonial['enabled']) && $testimonial['enabled'] === '1'
                    ];
                }
            }

            Setting::set('testimonials_items', json_encode($testimonials));
        } else {
            // If no testimonials data sent, keep existing or set empty array
            if (!Setting::get('testimonials_items')) {
                Setting::set('testimonials_items', json_encode([]));
            }
        }

        // Handle brands repeater
        if ($request->has('brands')) {
            $brands = [];
            foreach ($request->brands as $index => $brand) {
                if (!empty($brand['name']) || !empty($brand['image_url'])) {
                    $brands[] = [
                        'id' => $brand['id'] ?? $index + 1,
                        'name' => $brand['name'] ?? '',
                        'url' => $brand['url'] ?? '#',
                        'image_url' => $brand['image_url'] ?? '',
                        'width' => (int) ($brand['width'] ?? 120),
                        'height' => (int) ($brand['height'] ?? 60),
                        'order' => (int) ($brand['order'] ?? $index + 1),
                        'enabled' => isset($brand['enabled']) && $brand['enabled'] === '1'
                    ];
                }
            }

            Setting::set('brands_items', json_encode($brands));
        } else {
            // If no brands data sent, keep existing or set empty array
            if (!Setting::get('brands_items')) {
                Setting::set('brands_items', json_encode([]));
            }
        }

        // Handle team repeater
        if ($request->has('team')) {
            $teamMembers = [];
            foreach ($request->team as $index => $member) {
                if (!empty($member['name']) || !empty($member['position'])) {
                    // Build social media array
                    $social = [];
                    if (!empty($member['facebook'])) {
                        $social[] = [
                            'platform' => 'facebook',
                            'url' => $member['facebook'],
                            'icon' => 'icon-fb',
                            'className' => 'social-facebook'
                        ];
                    }
                    if (!empty($member['twitter'])) {
                        $social[] = [
                            'platform' => 'twitter',
                            'url' => $member['twitter'],
                            'icon' => 'icon-twitter',
                            'className' => 'social-twitter'
                        ];
                    }
                    if (!empty($member['instagram'])) {
                        $social[] = [
                            'platform' => 'instagram',
                            'url' => $member['instagram'],
                            'icon' => 'icon-instagram',
                            'className' => 'social-instagram'
                        ];
                    }
                    if (!empty($member['linkedin'])) {
                        $social[] = [
                            'platform' => 'linkedin',
                            'url' => $member['linkedin'],
                            'icon' => 'icon-linkedin',
                            'className' => 'social-linkedin'
                        ];
                    }

                    $teamMembers[] = [
                        'id' => $member['id'] ?? $index + 1,
                        'name' => $member['name'] ?? '',
                        'position' => $member['position'] ?? '',
                        'image_url' => $member['image_url'] ?? '',
                        'facebook' => $member['facebook'] ?? '',
                        'twitter' => $member['twitter'] ?? '',
                        'instagram' => $member['instagram'] ?? '',
                        'linkedin' => $member['linkedin'] ?? '',
                        'social' => $social,
                        'order' => (int) ($member['order'] ?? $index + 1),
                        'enabled' => isset($member['enabled']) && $member['enabled'] === '1'
                    ];
                }
            }

            Setting::set('team_items', json_encode($teamMembers));
        } else {
            // If no team data sent, keep existing or set empty array
            if (!Setting::get('team_items')) {
                Setting::set('team_items', json_encode([]));
            }
        }

        // Handle features repeater
        if ($request->has('features')) {
            $features = [];
            foreach ($request->features as $index => $feature) {
                if (!empty($feature['title']) || !empty($feature['description'])) {
                    $features[] = [
                        'id' => $feature['id'] ?? $index + 1,
                        'title' => $feature['title'] ?? '',
                        'description' => $feature['description'] ?? '',
                        'icon' => $feature['icon'] ?? '',
                        'order' => (int) ($feature['order'] ?? $index + 1),
                        'enabled' => isset($feature['enabled']) && $feature['enabled'] === '1'
                    ];
                }
            }

            Setting::set('features_items', json_encode($features));
        } else {
            // If no features data sent, keep existing or set empty array
            if (!Setting::get('features_items')) {
                Setting::set('features_items', json_encode([]));
            }
        }

        // Handle contact settings (no repeater, just individual fields)
        $contactFields = [
            'contact_heading',
            'contact_subheading',
            'contact_description',
            'contact_email',
            'contact_phone',
            'contact_address',
            'contact_hours_weekdays',
            'contact_hours_weekends',
            'contact_form_title',
            'contact_form_name_placeholder',
            'contact_form_email_placeholder',
            'contact_form_message_placeholder',
            'contact_form_submit_button',
            'contact_form_success_message',
            'contact_form_error_message',
            'contact_emailjs_service_id',
            'contact_emailjs_template_id',
            'contact_emailjs_public_key',
            'contact_map_iframe_src',
            'contact_map_enabled'
        ];

        foreach ($contactFields as $field) {
            if ($request->has("settings.{$field}")) {
                Setting::set($field, $request->input("settings.{$field}"));
            }
        }

        // Handle header/footer code injection
        $codeInjectionFields = [
            'header_code',
            'footer_code'
        ];

        foreach ($codeInjectionFields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}