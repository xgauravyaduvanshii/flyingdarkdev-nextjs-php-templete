<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontendContentController extends Controller
{
    public function layoutData()
    {
        $headerData = Setting::getJson('frontend_header_data', []);
        $footerData = Setting::getJson('frontend_footer_data', []);

        return response()->json([
            'headerData' => $headerData,
            'footerData' => $footerData,
            'branding' => [
                'logoLight' => Setting::getValue('frontend_logo_light', '/images/logo/logo.svg'),
                'logoDark' => Setting::getValue('frontend_logo_dark', '/images/logo/DarkModeLogo.svg'),
                'favicon' => Setting::getValue('frontend_favicon', '/favicon.ico'),
            ],
            'auth' => [
                'enableSignIn' => Setting::getValue('frontend_auth_enable_sign_in', '1') === '1',
                'enableSignUp' => Setting::getValue('frontend_auth_enable_sign_up', '1') === '1',
                'providers' => [
                    'github' => [
                        'enabled' => Setting::getValue('oauth_github_enabled', '0') === '1',
                    ],
                    'google' => [
                        'enabled' => Setting::getValue('oauth_google_enabled', '0') === '1',
                    ],
                ],
            ],
        ]);
    }

    public function pageData()
    {
        $pageData = Setting::getJson('frontend_page_data', []);

        return response()->json($pageData);
    }

    public function oauthSettings(Request $request)
    {
        $token = env('INTERNAL_API_TOKEN');
        $requestToken = $request->header('X-Internal-Token');

        if (!$token || $requestToken !== $token) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'github' => [
                'enabled' => Setting::getValue('oauth_github_enabled', '0') === '1',
                'clientId' => Setting::getValue('oauth_github_client_id', ''),
                'clientSecret' => Setting::getValue('oauth_github_client_secret', ''),
            ],
            'google' => [
                'enabled' => Setting::getValue('oauth_google_enabled', '0') === '1',
                'clientId' => Setting::getValue('oauth_google_client_id', ''),
                'clientSecret' => Setting::getValue('oauth_google_client_secret', ''),
            ],
        ]);
    }
}
