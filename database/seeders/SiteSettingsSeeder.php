<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;
use App\Enums\SiteSettingType;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── Company Identity ──────────────────────────────────────
            ['key' => 'company_name',        'value' => 'AsterX Solution',                    'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_tagline',     'value' => 'Truly Made for You.',                'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_email',       'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_phone',       'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_address',     'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_city',        'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],
            ['key' => 'company_description', 'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'company',  'is_public' => true],

            // ── Logo & Branding ───────────────────────────────────────
            ['key' => 'logo_light',          'value' => '',                                   'type' => SiteSettingType::Image,   'group' => 'branding', 'is_public' => true],
            ['key' => 'logo_dark',           'value' => '',                                   'type' => SiteSettingType::Image,   'group' => 'branding', 'is_public' => true],
            ['key' => 'favicon',             'value' => '',                                   'type' => SiteSettingType::Image,   'group' => 'branding', 'is_public' => true],

            // ── Social Media ──────────────────────────────────────────
            ['key' => 'social_instagram',    'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],
            ['key' => 'social_facebook',     'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],
            ['key' => 'social_twitter',      'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],
            ['key' => 'social_linkedin',     'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],
            ['key' => 'social_youtube',      'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],
            ['key' => 'social_tiktok',       'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'social',   'is_public' => true],

            // ── SEO ───────────────────────────────────────────────────
            ['key' => 'seo_meta_title',      'value' => 'AsterX Solution — Truly Made for You.', 'type' => SiteSettingType::Text, 'group' => 'seo',     'is_public' => false],
            ['key' => 'seo_meta_description','value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'seo',      'is_public' => false],
            ['key' => 'seo_og_image',        'value' => '',                                   'type' => SiteSettingType::Image,   'group' => 'seo',      'is_public' => false],
            ['key' => 'google_analytics_id', 'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'seo',      'is_public' => false],

            // ── Finance ───────────────────────────────────────────────
            ['key' => 'tax_enabled',         'value' => '0',                                  'type' => SiteSettingType::Boolean, 'group' => 'finance',  'is_public' => false],
            ['key' => 'tax_rate',            'value' => '11',                                 'type' => SiteSettingType::Text,    'group' => 'finance',  'is_public' => false],
            ['key' => 'invoice_due_days',    'value' => '14',                                 'type' => SiteSettingType::Text,    'group' => 'finance',  'is_public' => false],
            ['key' => 'quotation_valid_days','value' => '30',                                 'type' => SiteSettingType::Text,    'group' => 'finance',  'is_public' => false],
            ['key' => 'bank_accounts',       'value' => '[]',                                 'type' => SiteSettingType::Json,    'group' => 'finance',  'is_public' => false],

            // ── Contact ───────────────────────────────────────────────
            ['key' => 'contact_form_recipient', 'value' => '',                                'type' => SiteSettingType::Text,    'group' => 'contact',  'is_public' => false],
            ['key' => 'whatsapp_number',     'value' => '',                                   'type' => SiteSettingType::Text,    'group' => 'contact',  'is_public' => true],
        ];

        foreach ($settings as $setting) {
            SiteSetting::firstOrCreate(
                ['key' => $setting['key']],
                [
                    'value'     => $setting['value'],
                    'type'      => $setting['type'],
                    'group'     => $setting['group'],
                    'is_public' => $setting['is_public'],
                ]
            );
        }

        $this->command->info('✅ Site Settings seeded: ' . count($settings) . ' settings.');
    }
}
