<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('shop:create-admin {email} {--name=Admin}')]
#[Description('Create a shop admin (or make an existing user admin) and ask for a password')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = (string) $this->secret('Password (min. 12 characters)');

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->fill(['name' => (string) $this->option('name'), 'password' => $password]);
        $user->is_admin = true;
        $user->save();

        $this->components->info("Admin {$email} is ready. Log in at ".url('/admin'));

        return self::SUCCESS;
    }
}
