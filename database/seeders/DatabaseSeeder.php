<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GeneralSettingSeeder::class,
            LanguageSeeder::class,
            ExtensionSeeder::class,
            GatewaySeeder::class,
            NotificationTemplateSeeder::class,
            FrontendSeeder::class,
            PageSeeder::class,
        ]);

        $admin = Admin::firstOrNew(['username' => env('ADMIN_USERNAME')]);
        $admin->name = env('ADMIN_NAME');
        $admin->email = env('ADMIN_EMAIL');
        $admin->password = Hash::make(env('ADMIN_PASSWORD'));
        $admin->save();
    }
}
