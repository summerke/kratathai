<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Local/demo data only. On production create the admin with `php artisan shop:create-admin`.
     */
    public function run(): void
    {
        // An admin with the password "password" must never reach a public site.
        if (! app()->environment('local', 'testing')) {
            $this->command?->error('DatabaseSeeder only runs locally. For the demo menu use: php artisan db:seed --class=DemoMenuSeeder --force');

            return;
        }

        $admin = User::query()->firstOrNew(['email' => 'admin@example.com']);
        $admin->fill(['name' => 'Admin', 'password' => 'password']);
        $admin->is_admin = true;
        $admin->save();

        $this->call(DemoMenuSeeder::class);
    }
}
