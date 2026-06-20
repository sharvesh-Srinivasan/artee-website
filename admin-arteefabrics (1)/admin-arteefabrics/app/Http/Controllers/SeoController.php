<?php
namespace App\Http\Controllers;
use App\Models\SeoSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use DigitalDreams\Seo\SeoTools;

class SeoController extends Controller
{
    public function index()
    {
        // Get settings from both SeoSetting and Setting models for backwards compatibility
        $seoSettings = SeoSetting::firstOrNew();

        // Create a combined settings object with data from Setting model
        $settings = (object) [
            'meta_title' => Setting::get('meta_title', $seoSettings->meta_title ?? ''),
            'meta_description' => Setting::get('meta_description', $seoSettings->meta_description ?? ''),
            'meta_keywords' => Setting::get('meta_keywords', $seoSettings->meta_keywords ?? ''),
            'header_code' => Setting::get('header_code', $seoSettings->header_code ?? ''),
            'footer_code' => Setting::get('footer_code', $seoSettings->footer_code ?? ''),
            'robots_txt' => Setting::get('robots_txt', $seoSettings->robots_txt ?? ''),
            'htaccess' => Setting::get('htaccess', $seoSettings->htaccess ?? ''),
            'google_verification' => Setting::get('google_verification', $seoSettings->google_verification ?? ''),
            'bing_verification' => Setting::get('bing_verification', $seoSettings->bing_verification ?? ''),
            'yandex_verification' => Setting::get('yandex_verification', $seoSettings->yandex_verification ?? ''),
            'baidu_verification' => Setting::get('baidu_verification', $seoSettings->baidu_verification ?? ''),
            'company_info' => Setting::get('company_info', $seoSettings->company_info ?? ''),
            'personal_info' => Setting::get('personal_info', $seoSettings->personal_info ?? ''),
        ];

        return view('admin.seo.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // return $request->all();
        $data = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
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

        // Save ALL settings to the Setting model for API access
        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        // Save only non-header/footer settings to SeoSetting for backwards compatibility
        $seoData = $data;
        unset($seoData['header_code'], $seoData['footer_code']); // Remove these as they don't exist in seo_settings table

        SeoSetting::updateOrCreate(
            ['id' => 1], // Assuming you want to update the first record
            $seoData
        );
        // $settings = SeoSetting::updateone();
        // $settings->fill($data);
        // $settings->save();

        // Update robots.txt file
        if ($request->has('robots_txt')) {
            file_put_contents(public_path('robots.txt'), $request->robots_txt);
        }

        // Update .htaccess file
        if ($request->has('htaccess')) {
            file_put_contents(public_path('.htaccess'), $request->htaccess);
        }

        return back()->with('success', 'SEO settings updated successfully');
    }
}