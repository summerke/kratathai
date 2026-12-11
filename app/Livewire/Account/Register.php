<?php

namespace App\Livewire\Account;

use App\Models\User;
use App\Services\GuestOrders;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(GuestOrders $guestOrders): void
    {
        // Just ordered as a guest: start with the email address of that order.
        $this->email = (string) $guestOrders->latestEmail();
    }

    public function register(GuestOrders $guestOrders): void
    {
        $throttleKey = 'register|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->addError('email', __('Too many attempts. Please try again later.'));

            return;
        }

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Only these fields: an account made here is never an admin.
        $user = new User;
        $user->name = trim($data['name']);
        $user->email = mb_strtolower(trim($data['email']));
        $user->password = $data['password'];
        $user->save();
        RateLimiter::hit($throttleKey, 3600);

        event(new Registered($user));
        Auth::login($user, remember: true);
        session()->regenerate();
        $guestOrders->claimFor($user);

        $this->redirectRoute('account.orders', navigate: true);
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'email' => __('email address'),
            'password' => __('password'),
        ];
    }

    public function render(): View
    {
        return view('livewire.account.register')->title(__('Create an account'));
    }
}
