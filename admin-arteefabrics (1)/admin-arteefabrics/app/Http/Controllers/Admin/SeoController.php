<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use DigitalDreams\Seo\Models\Seo;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    // Display SEO tools dashboard
    public function index()
    {
        // Create a settings object with all needed properties
        $settings = (object) [
            'header_code' => Setting::get('header_code', ''),
            'footer_code' => Setting::get('footer_code', ''),
            'robots_txt' => Setting::get('robots_txt', ''),
            'htaccess' => Setting::get('htaccess', ''),
            'google_verification' => Setting::get('google_verification', ''),
            'bing_verification' => Setting::get('bing_verification', ''),
            'yandex_verification' => Setting::get('yandex_verification', ''),
            'baidu_verification' => Setting::get('baidu_verification', ''),
            'company_info' => Setting::get('company_info', ''),
            'personal_info' => Setting::get('personal_info', ''),
        ];

        return view('admin.seo.index', compact('settings'));
    }

    // General update method for all SEO settings
    public function update(Request $request)
    {
        $request->validate([
            'header_code' => 'nullable|string',
            'footer_code' => 'nullable|string',
            'robots_txt' => 'nullable|string',
            'htaccess' => 'nullable|string',
            'google_verification' => 'nullable|string',
            'bing_verification' => 'nullable|string',
            'yandex_verification' => 'nullable|string',
            'baidu_verification' => 'nullable|string',
            'company_info' => 'nullable|string',
            'personal_info' => 'nullable|string',
        ]);

        // Save all settings
        $settingsToSave = [
            'header_code',
            'footer_code',
            'robots_txt',
            'htaccess',
            'google_verification',
            'bing_verification',
            'yandex_verification',
            'baidu_verification',
            'company_info',
            'personal_info'
        ];

        foreach ($settingsToSave as $setting) {
            if ($request->has($setting)) {
                Setting::set($setting, $request->input($setting));
            }
        }

        // Handle robots.txt file update
        if ($request->has('robots_txt')) {
            try {
                File::put(public_path('robots.txt'), $request->robots_txt);
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to update robots.txt: ' . $e->getMessage());
            }
        }

        // Handle .htaccess file update (be careful!)
        if ($request->has('htaccess')) {
            try {
                File::put(public_path('.htaccess'), $request->htaccess);
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to update .htaccess: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'SEO settings updated successfully');
    }

    // Update basic SEO settings
    public function updateBasic(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'author' => 'nullable|string|max:255',
        ]);

        $seo = Seo::firstOrNew([]);
        $seo->fill($request->only(['title', 'description', 'keywords', 'author']));
        $seo->save();

        return back()->with('success', 'SEO settings updated successfully');
    }

    // Update robots.txt content
    public function updateRobots(Request $request)
    {
        $request->validate([
            'robots_content' => 'nullable|string',
        ]);

        Storage::disk('public')->put('robots.txt', $request->robots_content);

        return back()->with('success', 'robots.txt updated successfully');
    }

    // Update .htaccess content
    public function updateHtaccess(Request $request)
    {
        $request->validate([
            'htaccess_content' => 'nullable|string',
        ]);

        // Be very careful with .htaccess updates
        try {
            File::put(public_path('.htaccess'), $request->htaccess_content);
            return back()->with('success', '.htaccess updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update .htaccess: ' . $e->getMessage());
        }
    }

    // Update webmaster tools verification codes
    public function updateWebmasterTools(Request $request)
    {
        $request->validate([
            'google_verification' => 'nullable|string',
            'bing_verification' => 'nullable|string',
            'yandex_verification' => 'nullable|string',
            'baidu_verification' => 'nullable|string',
        ]);

        $seo = Seo::firstOrNew([]);
        $seo->fill($request->only([
            'google_verification',
            'bing_verification',
            'yandex_verification',
            'baidu_verification'
        ]));
        $seo->save();

        return back()->with('success', 'Webmaster tools updated successfully');
    }

    // Update company/personal info
    public function updateCompanyInfo(Request $request)
    {
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email',
            'personal_info' => 'nullable|string',
        ]);

        $seo = Seo::firstOrNew([]);
        $seo->fill($request->only([
            'company_name',
            'company_address',
            'company_phone',
            'company_email',
            'personal_info'
        ]));
        $seo->save();

        return back()->with('success', 'Company/Personal info updated successfully');
    }
}