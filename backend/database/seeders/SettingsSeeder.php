<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $headerData = [
            ['label' => 'About us', 'href' => '/#aboutus'],
            ['label' => 'Services', 'href' => '/#services'],
            ['label' => 'Contact', 'href' => '/contact'],
        ];

        $footerData = [
            'brand' => [
                'name' => 'FlyingDarkDev',
                'tagline' => "Transforming visions into digital masterpieces. Let's architect extraordinary experiences together.",
                'socialLinks' => [
                    [
                        'icon' => '/images/home/footerSocialIcon/twitter.svg',
                        'dark_icon' => '/images/home/footerSocialIcon/twitter_dark.svg',
                        'link' => 'https://twitter.com/DarkDev064',
                    ],
                    [
                        'icon' => '/images/home/footerSocialIcon/linkedin.svg',
                        'dark_icon' => '/images/home/footerSocialIcon/linkedin_dark.svg',
                        'link' => 'https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318',
                    ],
                    [
                        'icon' => '/images/home/footerSocialIcon/dribble.svg',
                        'dark_icon' => '/images/home/footerSocialIcon/dribble_dark.svg',
                        'link' => 'https://dribbble.com',
                    ],
                    [
                        'icon' => '/images/home/footerSocialIcon/instagram.svg',
                        'dark_icon' => '/images/home/footerSocialIcon/instagram_dark.svg',
                        'link' => 'https://instagram.com',
                    ],
                ],
            ],
            'sitemap' => [
                'name' => 'Sitemap',
                'links' => [
                    ['name' => 'Contact us', 'url' => '/contact'],
                    ['name' => 'About us', 'url' => '/#aboutus'],
                    ['name' => 'Work', 'url' => '/#work'],
                    ['name' => 'Services', 'url' => '/#services'],
                    ['name' => 'Pricing', 'url' => '/#pricing'],
                ],
            ],
            'otherPages' => [
                'name' => 'Other Pages',
                'links' => [
                    ['name' => 'Error 404', 'url' => '/not-found'],
                    ['name' => 'Terms & Conditions', 'url' => '/terms-and-conditions'],
                    ['name' => 'Privacy Policy', 'url' => '/privacy-policy'],
                    ['name' => 'Documentation', 'url' => '/documentation'],
                ],
            ],
            'contactDetails' => [
                'name' => 'Contact Details',
                'address' => 'Digital Innovation FlyingDarkDev , India',
                'email' => 'hello@flyingdarkdev.com',
                'phone' => '+91 9876543210',
            ],
            'copyright' => '©2025 FlyingDarkDev. All Rights Reserved',
        ];

        $pageData = [
            'avatarList' => [
                ['image' => '/images/home/avatar_1.jpg', 'title' => 'Sarah Johnson'],
                ['image' => '/images/home/avatar_2.jpg', 'title' => 'Olivia Miller'],
                ['image' => '/images/home/avatar_3.jpg', 'title' => 'Sophia Roberts'],
                ['image' => '/images/home/avatar_4.jpg', 'title' => 'Isabella Clark'],
            ],
            'brandList' => [
                [
                    'image' => '/images/home/brand/flyingdarkdev-light.svg',
                    'darkImg' => '/images/home/brand/flyingdarkdev-dark.svg',
                    'title' => 'flyingdarkdev',
                ],
                [
                    'image' => '/images/home/brand/Blacky.svg',
                    'darkImg' => '/images/home/brand/Blacky.svg',
                    'title' => 'blacky',
                ],
                [
                    'image' => '/images/home/brand/flyingdarkdev-light.svg',
                    'darkImg' => '/images/home/brand/flyingdarkdev-dark.svg',
                    'title' => 'flyingdarkdev',
                ],
                [
                    'image' => '/images/home/brand/Blacky.svg',
                    'darkImg' => '/images/home/brand/Blacky.svg',
                    'title' => 'blacky',
                ],
                [
                    'image' => '/images/home/brand/flyingdarkdev-light.svg',
                    'darkImg' => '/images/home/brand/flyingdarkdev-dark.svg',
                    'title' => 'flyingdarkdev',
                ],
            ],
            'innovationList' => [
                [
                    'image' => '/images/home/innovation/brand.svg',
                    'title' => "Strategic\nBrand Architecture",
                    'bg_color' => 'bg-purple/20',
                    'txt_color' => 'text-purple',
                ],
                [
                    'image' => '/images/home/innovation/digitalmarketing.svg',
                    'title' => 'Digital Growth Strategies',
                    'bg_color' => 'bg-blue/20',
                    'txt_color' => 'text-blue',
                ],
                [
                    'image' => '/images/home/innovation/uiux.svg',
                    'title' => 'User Experience Excellence',
                    'bg_color' => 'bg-orange/20',
                    'txt_color' => 'text-orange',
                ],
                [
                    'image' => '/images/home/innovation/analitics.svg',
                    'title' => 'Data-Driven Intelligence',
                    'bg_color' => 'bg-green/20',
                    'txt_color' => 'text-green',
                ],
                [
                    'image' => '/images/home/innovation/webdevp.svg',
                    'title' => 'Advanced Web Solutions',
                    'bg_color' => 'bg-pink/20',
                    'txt_color' => 'text-pink',
                ],
            ],
            'creativeMindList' => [
                [
                    'image' => '/images/home/creative/creative_img_1.png',
                    'name' => 'Gaurav Yadav',
                    'position' => 'Full Stack Developer',
                    'twitterLink' => 'https://x.com/DarkDev064',
                    'linkedinLink' => 'https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318',
                ],
                [
                    'image' => '/images/home/creative/creative_img_2.png',
                    'name' => 'Anu',
                    'position' => 'Social Media Specialist',
                    'twitterLink' => 'https://x.com/',
                    'linkedinLink' => 'https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318',
                ],
                [
                    'image' => '/images/home/creative/creative_img_3.png',
                    'name' => 'Abhi Yaduvanshii',
                    'position' => 'Product Designer',
                    'twitterLink' => 'https://x.com/DarkDev064',
                    'linkedinLink' => 'https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318',
                ],
                [
                    'image' => '/images/home/creative/creative_img_4.png',
                    'name' => 'Anux',
                    'position' => 'UI Designer',
                    'twitterLink' => 'https://x.com/',
                    'linkedinLink' => 'https://in.linkedin.com/gaurav-kumar-yadav-bb67b6318',
                ],
            ],
            'WebResultTagList' => [
                [
                    'image' => '/images/home/result/creativity.svg',
                    'name' => 'Creative Excellence',
                    'bg_color' => 'bg-purple/20',
                    'txt_color' => 'text-purple',
                ],
                [
                    'image' => '/images/home/result/innovation.svg',
                    'name' => 'Digital Innovation',
                    'bg_color' => 'bg-blue/20',
                    'txt_color' => 'text-blue',
                ],
                [
                    'image' => '/images/home/result/strategy.svg',
                    'name' => 'Strategic Vision',
                    'bg_color' => 'bg-orange/20',
                    'txt_color' => 'text-orange',
                ],
            ],
            'startupPlanList' => [
                [
                    'plan_bg_color' => 'bg-pale-yellow',
                    'text_color' => 'text-dark_black',
                    'descp_color' => 'dark_black/60',
                    'border_color' => 'border-dark_black/10',
                    'plan_name' => 'Launch Pad',
                    'plan_descp' => 'Perfect for startups and emerging businesses ready to soar with FlyingDarkDev',
                    'plan_price' => '$150',
                    'icon_img' => '/images/home/startupPlan/white_tick.svg',
                    'plan_feature' => [
                        'Rapid Design Iterations Every 2 Days',
                        'Expert Design Team Support',
                        'Advanced SEO Optimization',
                        'Comprehensive Monthly Analytics',
                        'Bi-weekly Strategy Sessions',
                        'Premium Asset Library Access',
                    ],
                ],
                [
                    'plan_bg_color' => 'bg-purple_blue',
                    'text_color' => 'text-white',
                    'descp_color' => 'white/60',
                    'border_color' => 'border-white/10',
                    'plan_name' => 'Skyrocket Pro',
                    'plan_descp' => "Elevate your vision with FlyingDarkDev's premium development and design excellence",
                    'plan_price' => '$300',
                    'icon_img' => '/images/home/startupPlan/black_tick.svg',
                    'plan_feature' => [
                        'Daily Design & Development Updates',
                        'Elite Senior Development Team',
                        'AI-Powered Development Framework',
                        'Full-Stack Creative Solutions',
                        'Weekly Strategic Planning Calls',
                        'Unlimited Premium Resources',
                    ],
                ],
            ],
            'faqList' => [
                [
                    'faq_que' => 'What transformative services does FlyingDarkDev offer?',
                    'faq_ans' => 'FlyingDarkDev crafts exceptional digital experiences including custom web development, mobile applications, UI/UX design, and innovative digital solutions that propel your business to new heights.',
                ],
                [
                    'faq_que' => 'What is the typical timeline for a FlyingDarkDev project?',
                    'faq_ans' => 'Project timelines vary based on complexity and scope. Typically, our agile development process delivers MVPs in 4-8 weeks, while comprehensive solutions may take 8-16 weeks. We prioritize quality without compromising speed.',
                ],
                [
                    'faq_que' => 'How does FlyingDarkDev structure its pricing model?',
                    'faq_ans' => 'FlyingDarkDev offers flexible pricing tailored to your needs. Choose from our Launch Pad or Skyrocket Pro plans, or opt for custom enterprise solutions. We believe in transparent pricing with no hidden costs.',
                ],
                [
                    'faq_que' => 'Does FlyingDarkDev provide post-launch support and maintenance?',
                    'faq_ans' => 'Absolutely! FlyingDarkDev stands by your side even after launch. We offer comprehensive support packages including bug fixes, performance optimization, feature updates, and 24/7 technical assistance to ensure your digital success.',
                ],
                [
                    'faq_que' => 'How will FlyingDarkDev keep me updated throughout the project?',
                    'faq_ans' => 'Transparency is our cornerstone. FlyingDarkDev provides daily progress updates, weekly strategy meetings, real-time project tracking, and dedicated communication channels to keep you informed and involved at every step.',
                ],
                [
                    'faq_que' => 'What technologies does FlyingDarkDev specialize in?',
                    'faq_ans' => 'FlyingDarkDev masters cutting-edge technologies including React, Next.js, TypeScript, Node.js, and modern cloud platforms. We stay ahead of digital trends to deliver future-proof solutions that scale with your vision.',
                ],
            ],
            'termsContentHtml' => '',
            'privacyContentHtml' => '',
            'documentationContentHtml' => '',
            'contactContentHtml' => '',
            'contactFormEnabled' => true,
        ];

        $settings = [
            [
                'key' => 'app_name',
                'value' => 'FlyingDarkDev Admin',
                'type' => 'text',
                'description' => 'Application name displayed in the header',
            ],
            [
                'key' => 'app_logo',
                'value' => null,
                'type' => 'image',
                'description' => 'Application logo displayed in the header',
            ],
            [
                'key' => 'primary_color',
                'value' => '#3b82f6',
                'type' => 'color',
                'description' => 'Primary theme color for the application',
            ],
            [
                'key' => 'secondary_color',
                'value' => '#a855f7',
                'type' => 'color',
                'description' => 'Secondary theme color for the application',
            ],
            [
                'key' => 'registration_enabled',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable or disable user registration',
            ],
            [
                'key' => 'email_notifications',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable or disable email notifications',
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'description' => 'Enable or disable maintenance mode',
            ],
            [
                'key' => 'max_users',
                'value' => '1000',
                'type' => 'number',
                'description' => 'Maximum number of users allowed',
            ],
            [
                'key' => 'frontend_logo_light',
                'value' => '/images/logo/logo.svg',
                'type' => 'text',
                'description' => 'Frontend logo (light mode)',
            ],
            [
                'key' => 'frontend_logo_dark',
                'value' => '/images/logo/DarkModeLogo.svg',
                'type' => 'text',
                'description' => 'Frontend logo (dark mode)',
            ],
            [
                'key' => 'frontend_favicon',
                'value' => '/favicon.ico',
                'type' => 'text',
                'description' => 'Frontend favicon',
            ],
            [
                'key' => 'frontend_base_url',
                'value' => 'http://localhost:3000',
                'type' => 'text',
                'description' => 'Frontend base URL',
            ],
            [
                'key' => 'frontend_auth_enable_sign_in',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable frontend sign in',
            ],
            [
                'key' => 'frontend_auth_enable_sign_up',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable frontend sign up',
            ],
            [
                'key' => 'oauth_github_enabled',
                'value' => '0',
                'type' => 'boolean',
                'description' => 'Enable GitHub OAuth',
            ],
            [
                'key' => 'oauth_google_enabled',
                'value' => '0',
                'type' => 'boolean',
                'description' => 'Enable Google OAuth',
            ],
            [
                'key' => 'oauth_github_client_id',
                'value' => '',
                'type' => 'text',
                'description' => 'GitHub OAuth client ID',
            ],
            [
                'key' => 'oauth_github_client_secret',
                'value' => '',
                'type' => 'text',
                'description' => 'GitHub OAuth client secret',
            ],
            [
                'key' => 'oauth_google_client_id',
                'value' => '',
                'type' => 'text',
                'description' => 'Google OAuth client ID',
            ],
            [
                'key' => 'oauth_google_client_secret',
                'value' => '',
                'type' => 'text',
                'description' => 'Google OAuth client secret',
            ],
            [
                'key' => 'frontend_header_data',
                'value' => json_encode($headerData, JSON_UNESCAPED_SLASHES),
                'type' => 'json',
                'description' => 'Frontend header data',
            ],
            [
                'key' => 'frontend_footer_data',
                'value' => json_encode($footerData, JSON_UNESCAPED_SLASHES),
                'type' => 'json',
                'description' => 'Frontend footer data',
            ],
            [
                'key' => 'frontend_page_data',
                'value' => json_encode($pageData, JSON_UNESCAPED_SLASHES),
                'type' => 'json',
                'description' => 'Frontend landing page data',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
