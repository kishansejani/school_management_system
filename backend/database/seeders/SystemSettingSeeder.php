<?php

namespace Database\Seeders;

use App\Services\ThemeService;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        app(ThemeService::class)->updateSystemTheme(ThemeService::DEFAULT_THEME);
    }
}
