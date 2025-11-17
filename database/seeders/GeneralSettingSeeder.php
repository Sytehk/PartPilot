<?php

namespace Database\Seeders;

use App\Models\GeneralSetting;
use Illuminate\Database\Seeder;

class GeneralSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (GeneralSetting::exists()) {
            return;
        }

        $setting = new GeneralSetting();
        $setting->site_name           = 'PartPilot';
        $setting->cur_text            = 'USD';
        $setting->cur_sym             = '$';
        $setting->email_from          = 'no-reply@example.com';
        $setting->email_from_name     = 'PartPilot';
        $setting->email_template      = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;"><h2>{{site_name}}</h2><p>Hello {{fullname}} ({{username}}),</p><div>{{message}}</div><p style="color: #888; font-size: 12px;">This email was sent by {{site_name}}.</p></div>';
        $setting->sms_template        = 'Hi {{fullname}} ({{username}}), {{message}}';
        $setting->sms_from            = 'PartPilot';
        $setting->push_title          = 'PartPilot';
        $setting->push_template       = 'Hi {{fullname}} ({{username}}), {{message}}';
        $setting->base_color          = 'B91C1C';
        $setting->secondary_color     = '1F2937';
        $setting->mail_config         = ['name' => 'php'];
        $setting->sms_config          = [
            'name'          => 'custom',
            'clickatell'    => ['api_key' => ''],
            'infobip'       => ['username' => '', 'password' => ''],
            'message_bird'  => ['api_key' => ''],
            'nexmo'         => ['api_key' => '', 'api_secret' => ''],
            'sms_broadcast' => ['username' => '', 'password' => ''],
            'twilio'        => ['account_sid' => '', 'auth_token' => '', 'from' => ''],
            'text_magic'    => ['username' => '', 'apiv2_key' => ''],
            'custom'        => [
                'method'  => 'get',
                'url'     => '',
                'headers' => ['name' => [], 'value' => []],
                'body'    => ['name' => [], 'value' => []],
            ],
        ];
        $setting->firebase_config     = [
            'apiKey'            => '',
            'authDomain'        => '',
            'projectId'         => '',
            'storageBucket'     => '',
            'messagingSenderId' => '',
            'appId'             => '',
            'measurementId'     => '',
        ];
        $setting->global_shortcodes   = [
            'site_name'       => 'Name of your site',
            'site_currency'   => 'Currency of your site',
            'currency_symbol' => 'Symbol of currency',
        ];
        $setting->socialite_credentials = [
            'google'   => ['client_id' => '', 'client_secret' => '', 'status' => 0],
            'facebook' => ['client_id' => '', 'client_secret' => '', 'status' => 0],
            'linkedin' => ['client_id' => '', 'client_secret' => '', 'status' => 0],
        ];
        $setting->config_progress     = [];
        $setting->ev                  = 0;
        $setting->en                  = 0;
        $setting->sv                  = 0;
        $setting->sn                  = 0;
        $setting->pn                  = 0;
        $setting->force_ssl           = 0;
        $setting->maintenance_mode    = 0;
        $setting->secure_password     = 0;
        $setting->agree               = 1;
        $setting->multi_language      = 1;
        $setting->registration        = 1;
        $setting->has_cod             = 1;
        $setting->show_unit           = 0;
        $setting->active_template     = 'basic';
        $setting->paginate_number     = 20;
        $setting->currency_format     = 1;
        $setting->order_number_prefix = 'ORD';
        $setting->default_engine      = 2;
        $setting->save();
    }
}
