<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Enums\SiteSettingType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view settings'), 403);

        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->can('edit settings'), 403);

        $validated = $request->validate([
            // General & Branding
            'company_name'           => 'required|string|max:190',
            'company_tagline'        => 'nullable|string|max:190',
            'company_description'    => 'nullable|string|max:1000',
            'default_currency'       => 'nullable|string|max:10',
            'timezone'               => 'nullable|string|max:60',
            'logo_light_file'        => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'favicon_file'           => 'nullable|image|mimes:png,ico,webp,svg|max:1024',

            // Company & Contact
            'company_email'          => 'nullable|email|max:190',
            'company_phone'          => 'nullable|string|max:50',
            'whatsapp_number'        => 'nullable|string|max:50',
            'company_address'        => 'nullable|string|max:500',
            'company_city'           => 'nullable|string|max:120',
            'contact_form_recipient' => 'nullable|email|max:190',

            // Social Media
            'social_instagram'       => 'nullable|url|max:300',
            'social_facebook'        => 'nullable|url|max:300',
            'social_linkedin'        => 'nullable|url|max:300',
            'social_twitter'         => 'nullable|url|max:300',
            'social_youtube'         => 'nullable|url|max:300',
            'social_tiktok'          => 'nullable|url|max:300',

            // SEO Settings
            'seo_meta_title'         => 'nullable|string|max:190',
            'seo_meta_description'   => 'nullable|string|max:320',
            'google_analytics_id'    => 'nullable|string|max:80',

            // Finance Settings
            'tax_enabled'            => 'nullable|boolean',
            'tax_rate'               => 'nullable|numeric|min:0|max:100',
            'invoice_due_days'       => 'nullable|integer|min:1|max:365',
            'quotation_valid_days'   => 'nullable|integer|min:1|max:365',
        ]);

        $definitions = [
            'company_name'           => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'company_tagline'        => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'company_description'    => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'default_currency'       => ['group' => 'general',  'type' => SiteSettingType::Text,    'public' => true],
            'timezone'               => ['group' => 'general',  'type' => SiteSettingType::Text,    'public' => false],
            'company_email'          => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'company_phone'          => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'whatsapp_number'        => ['group' => 'contact',  'type' => SiteSettingType::Text,    'public' => true],
            'company_address'        => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'company_city'           => ['group' => 'company',  'type' => SiteSettingType::Text,    'public' => true],
            'contact_form_recipient' => ['group' => 'contact',  'type' => SiteSettingType::Text,    'public' => false],
            'social_instagram'       => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'social_facebook'        => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'social_linkedin'        => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'social_twitter'         => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'social_youtube'         => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'social_tiktok'          => ['group' => 'social',   'type' => SiteSettingType::Text,    'public' => true],
            'seo_meta_title'         => ['group' => 'seo',      'type' => SiteSettingType::Text,    'public' => true],
            'seo_meta_description'   => ['group' => 'seo',      'type' => SiteSettingType::Text,    'public' => true],
            'google_analytics_id'    => ['group' => 'seo',      'type' => SiteSettingType::Text,    'public' => false],
            'tax_enabled'            => ['group' => 'finance',  'type' => SiteSettingType::Boolean, 'public' => false],
            'tax_rate'               => ['group' => 'finance',  'type' => SiteSettingType::Text,    'public' => false],
            'invoice_due_days'       => ['group' => 'finance',  'type' => SiteSettingType::Text,    'public' => false],
            'quotation_valid_days'   => ['group' => 'finance',  'type' => SiteSettingType::Text,    'public' => false],
        ];

        foreach ($definitions as $key => $meta) {
            $val = $key === 'tax_enabled'
                ? ($request->boolean('tax_enabled') ? '1' : '0')
                : ($validated[$key] ?? '');

            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value'     => (string) $val,
                    'type'      => $meta['type'],
                    'group'     => $meta['group'],
                    'is_public' => $meta['public'],
                ]
            );
        }

        if ($request->hasFile('logo_light_file')) {
            $file = $request->file('logo_light_file');
            $path = \App\Support\AsterMedia::save($file, 'branding', 'logo-' . Str::random(6) . '.' . $file->getClientOriginalExtension());
            SiteSetting::updateOrCreate(
                ['key' => 'logo_light'],
                ['value' => $path, 'type' => SiteSettingType::Image, 'group' => 'branding', 'is_public' => true]
            );
        }

        if ($request->hasFile('favicon_file')) {
            $file = $request->file('favicon_file');
            $path = \App\Support\AsterMedia::save($file, 'branding', 'favicon-' . Str::random(6) . '.' . $file->getClientOriginalExtension());
            SiteSetting::updateOrCreate(
                ['key' => 'favicon'],
                ['value' => $path, 'type' => SiteSettingType::Image, 'group' => 'branding', 'is_public' => true]
            );
        }

        SiteSetting::clearCache();
        ActivityLogger::log('settings.updated', 'Pengaturan sistem dan konfigurasi website diperbarui');

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website dan bisnis berhasil disimpan.');
    }
}
