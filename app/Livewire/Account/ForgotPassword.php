<?php

namespace App\Livewire\Account;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $email = '';

    public bool $sent = false;

    public function sendLink(): void
    {
        $this->validate(['email' => ['required', 'email']]);

        $throttleKey = 'password-reset|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->addError('email', __('passwords.throttled'));

            return;
        }

        RateLimiter::hit($throttleKey, 300);
        Password::sendResetLink(['email' => $this->email]);

        // Same answer whether or not the address has an account, so nobody can find out who is a customer.
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.account.forgot-password')->title(__('Forgot your password?'));
    }
}
