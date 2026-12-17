<?php

use App\Http\Controllers\LogoutController;
use App\Http\Controllers\MollieWebhookController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PayNlExchangeController;
use App\Livewire\Account\ForgotPassword;
use App\Livewire\Account\Login;
use App\Livewire\Account\OrderHistory;
use App\Livewire\Account\Register;
use App\Livewire\Account\ResetPassword;
use App\Livewire\CartPage;
use App\Livewire\CheckoutPage;
use App\Livewire\MenuPage;
use App\Livewire\OrderStatus;
use App\Livewire\ReservationDecision;
use App\Livewire\ReservationDetails;
use App\Livewire\ReservationPage;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menukaart', [PageController::class, 'menuCard'])->name('menu-card');
Route::get('/catering-en-feesten', [PageController::class, 'catering'])->name('catering');
Route::get('/reserveren', ReservationPage::class)->name('reservations.create');
Route::get('/reservering/{reservation}', ReservationDetails::class)->name('reservations.show');
Route::get('/reservering/{reservation}/beoordelen', ReservationDecision::class)->middleware('signed')->name('reservations.decide');

Route::get('/bestellen', MenuPage::class)->name('menu');
Route::get('/bestelling', CartPage::class)->name('cart');
Route::get('/afrekenen', CheckoutPage::class)->name('checkout');
Route::get('/bestelling/{order}', OrderStatus::class)->name('orders.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/inloggen', Login::class)->name('login');
    Route::get('/registreren', Register::class)->name('register');
    Route::get('/wachtwoord-vergeten', ForgotPassword::class)->name('password.request');
    Route::get('/wachtwoord-herstellen/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/mijn-bestellingen', OrderHistory::class)->name('account.orders');
    Route::post('/uitloggen', LogoutController::class)->name('logout');
});

Route::post('/webhooks/mollie', MollieWebhookController::class)
    ->middleware('throttle:60,1')
    ->name('webhooks.mollie');

Route::match(['get', 'post'], '/webhooks/paynl/{order}', PayNlExchangeController::class)
    ->middleware('throttle:60,1')
    ->name('webhooks.paynl');
