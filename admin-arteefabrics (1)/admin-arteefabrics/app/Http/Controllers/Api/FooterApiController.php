<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;
use App\Models\supportSession;

class FooterApiController extends Controller
{
    public function show()
    {
        $footer = Footer::first();
        if (!$footer) {
            return response()->json(['message' => 'Footer not found'], 404);
        }
        return response()->json([
            'company_name' => $footer->company_name,
            'address' => $footer->address,
            'email' => $footer->email,
            'phone' => $footer->phone,
            'social_links' => $footer->social_links,
            'newsletter_text' => $footer->newsletter_text,
            'copyright' => $footer->copyright,
            'footer_color' => $footer->footer_color,
            'header_color' => $footer->header_color,
            'map_link' => $footer->map_link,
            'site_name' => $footer->site_name,
            'site_logo' => $footer->site_logo ?  $footer->site_logo : null,
        ]);
    }
    public function supportSession()
    {
        $supportSessions = supportSession::get()->select('id', 'icon', 'title', 'description');
        if ($supportSessions->isEmpty()) {
            return response()->json(['message' => 'No support sessions found'], 404);
        }
        return response()->json($supportSessions);
    }
} 