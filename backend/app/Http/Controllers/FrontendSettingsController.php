<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ActivityLog;

class FrontendSettingsController extends Controller
{
    public function index(): View
    {
        $headerData = Setting::getJson('frontend_header_data', []);
        $footerData = Setting::getJson('frontend_footer_data', []);
        $pageData = Setting::getJson('frontend_page_data', []);

        return view('frontend-settings.index', [
            'branding' => [
                'logo_light' => Setting::getValue('frontend_logo_light', '/images/logo/logo.svg'),
                'logo_dark' => Setting::getValue('frontend_logo_dark', '/images/logo/DarkModeLogo.svg'),
                'favicon' => Setting::getValue('frontend_favicon', '/favicon.ico'),
                'base_url' => Setting::getValue('frontend_base_url', 'http://localhost:3000'),
            ],
            'auth' => [
                'enable_sign_in' => Setting::getValue('frontend_auth_enable_sign_in', '1') === '1',
                'enable_sign_up' => Setting::getValue('frontend_auth_enable_sign_up', '1') === '1',
                'github_enabled' => Setting::getValue('oauth_github_enabled', '0') === '1',
                'google_enabled' => Setting::getValue('oauth_google_enabled', '0') === '1',
                'github_client_id' => Setting::getValue('oauth_github_client_id', ''),
                'github_client_secret' => Setting::getValue('oauth_github_client_secret', ''),
                'google_client_id' => Setting::getValue('oauth_google_client_id', ''),
                'google_client_secret' => Setting::getValue('oauth_google_client_secret', ''),
            ],
            'headerDataJson' => json_encode($headerData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'footerDataJson' => json_encode($footerData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'pageDataJson' => json_encode($pageData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'branding_logo_light' => ['nullable', 'string', 'max:2048'],
            'branding_logo_dark' => ['nullable', 'string', 'max:2048'],
            'branding_favicon' => ['nullable', 'string', 'max:2048'],
            'branding_base_url' => ['nullable', 'string', 'max:2048'],
            'header_data' => ['required', 'string'],
            'footer_data' => ['required', 'string'],
            'page_data' => ['required', 'string'],
            'github_client_id' => ['nullable', 'string', 'max:255'],
            'github_client_secret' => ['nullable', 'string', 'max:255'],
            'google_client_id' => ['nullable', 'string', 'max:255'],
            'google_client_secret' => ['nullable', 'string', 'max:255'],
        ]);

        $headerDataRaw = $request->input('header_data');
        $footerDataRaw = $request->input('footer_data');
        $pageDataRaw = $request->input('page_data');

        $headerData = json_decode($headerDataRaw, true);
        $headerError = json_last_error();

        $footerData = json_decode($footerDataRaw, true);
        $footerError = json_last_error();

        $pageData = json_decode($pageDataRaw, true);
        $pageError = json_last_error();

        if ($headerError !== JSON_ERROR_NONE || $footerError !== JSON_ERROR_NONE || $pageError !== JSON_ERROR_NONE) {
            return back()->withErrors(['json' => 'One or more JSON fields are invalid. Please check formatting.']);
        }

        Setting::setValue('frontend_logo_light', $request->input('branding_logo_light'), 'text', 'Frontend logo (light mode)');
        Setting::setValue('frontend_logo_dark', $request->input('branding_logo_dark'), 'text', 'Frontend logo (dark mode)');
        Setting::setValue('frontend_favicon', $request->input('branding_favicon'), 'text', 'Frontend favicon URL');
        Setting::setValue('frontend_base_url', $request->input('branding_base_url'), 'text', 'Frontend base URL');

        Setting::setValue('frontend_auth_enable_sign_in', $request->boolean('enable_sign_in') ? '1' : '0', 'boolean', 'Enable frontend sign in');
        Setting::setValue('frontend_auth_enable_sign_up', $request->boolean('enable_sign_up') ? '1' : '0', 'boolean', 'Enable frontend sign up');
        Setting::setValue('oauth_github_enabled', $request->boolean('github_enabled') ? '1' : '0', 'boolean', 'Enable GitHub OAuth');
        Setting::setValue('oauth_google_enabled', $request->boolean('google_enabled') ? '1' : '0', 'boolean', 'Enable Google OAuth');
        Setting::setValue('oauth_github_client_id', $request->input('github_client_id'), 'text', 'GitHub OAuth client ID');
        Setting::setValue('oauth_github_client_secret', $request->input('github_client_secret'), 'text', 'GitHub OAuth client secret');
        Setting::setValue('oauth_google_client_id', $request->input('google_client_id'), 'text', 'Google OAuth client ID');
        Setting::setValue('oauth_google_client_secret', $request->input('google_client_secret'), 'text', 'Google OAuth client secret');

        Setting::setValue('frontend_header_data', json_encode($headerData, JSON_UNESCAPED_SLASHES), 'json', 'Frontend header data');
        Setting::setValue('frontend_footer_data', json_encode($footerData, JSON_UNESCAPED_SLASHES), 'json', 'Frontend footer data');
        Setting::setValue('frontend_page_data', json_encode($pageData, JSON_UNESCAPED_SLASHES), 'json', 'Frontend landing page data');

        ActivityLog::record('frontend_settings', 'Frontend settings updated');

        return redirect()->route('frontend-settings.index')
            ->with('success', 'Frontend settings updated successfully.');
    }
}
