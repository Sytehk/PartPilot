<?php

namespace Database\Seeders;

use App\Models\Extension;
use Illuminate\Database\Seeder;

class ExtensionSeeder extends Seeder
{
    public function run(): void
    {
        $extensions = [
            [
                'act'         => 'tawk-chat',
                'name'        => 'Tawk.to',
                'description' => 'Key location is shown below',
                'image'       => 'tawky_big.png',
                'script'      => '<script>var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();(function(){var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];s1.async=true;s1.src="https://embed.tawk.to/{{app_key}}";s1.charset="UTF-8";s1.setAttribute("crossorigin","*");s0.parentNode.insertBefore(s1,s0);})();</script>',
                'shortcode'   => ['app_key' => ['title' => 'App Key', 'value' => '']],
                'support'     => 'twak.png',
            ],
            [
                'act'         => 'google-recaptcha2',
                'name'        => 'Google Recaptcha 2',
                'description' => 'Key location is shown below',
                'image'       => 'recaptcha3.png',
                'script'      => '<script src="https://www.google.com/recaptcha/api.js"></script><div class="g-recaptcha" data-sitekey="{{site_key}}" data-callback="verifyCaptcha"></div><div id="g-recaptcha-error"></div>',
                'shortcode'   => [
                    'site_key'   => ['title' => 'Site Key', 'value' => ''],
                    'secret_key' => ['title' => 'Secret Key', 'value' => ''],
                ],
                'support'     => 'recaptcha.png',
            ],
            [
                'act'         => 'custom-captcha',
                'name'        => 'Custom Captcha',
                'description' => 'Just put any random string',
                'image'       => 'customcaptcha.png',
                'script'      => null,
                'shortcode'   => ['random_key' => ['title' => 'Random String', 'value' => 'PartPilotCaptcha']],
                'support'     => 'na',
            ],
            [
                'act'         => 'google-analytics',
                'name'        => 'Google Analytics',
                'description' => 'Key location is shown below',
                'image'       => 'google_analytics.png',
                'script'      => '<script async src="https://www.googletagmanager.com/gtag/js?id={{measurement_id}}"></script><script>window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag("js", new Date());gtag("config", "{{measurement_id}}");</script>',
                'shortcode'   => ['measurement_id' => ['title' => 'Measurement ID', 'value' => '']],
                'support'     => 'ganalytics.png',
            ],
            [
                'act'         => 'fb-comment',
                'name'        => 'Facebook Comment',
                'description' => 'Key location is shown below',
                'image'       => 'Facebook.png',
                'script'      => '<div id="fb-root"></div><script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v4.0&appId={{app_key}}&autoLogAppEvents=1"></script>',
                'shortcode'   => ['app_key' => ['title' => 'App Key', 'value' => '']],
                'support'     => 'fb_com.png',
            ],
        ];

        foreach ($extensions as $data) {
            if (Extension::where('act', $data['act'])->exists()) {
                continue;
            }

            $extension              = new Extension();
            $extension->act         = $data['act'];
            $extension->name        = $data['name'];
            $extension->description = $data['description'];
            $extension->image       = $data['image'];
            $extension->script      = $data['script'];
            $extension->shortcode   = $data['shortcode'];
            $extension->support     = $data['support'];
            $extension->status      = 0;
            $extension->save();
        }
    }
}
