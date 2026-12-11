<?php

/*
 * Helper for SlotConcurrencyTest: places one pickup order in a slot from its own PHP process,
 * like a guest checking out on their own phone. Waits until the given moment so all processes
 * hit the checkout at the same time. Prints "placed" or "refused".
 *
 * Usage: php tests/Support/place-order-in-slot.php {dish id} {date} {time} {start at, unix time with decimals}
 */

use App\Exceptions\ShopException;
use App\Models\Dish;
use App\Services\Cart;
use App\Services\CheckoutService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[, $dishId, $date, $time, $startAt] = $argv;

$app->instance('session.store', new Store('guest', new ArraySessionHandler(10)));

$cart = $app->make(Cart::class);
$cart->choosePickup();
$cart->add(Dish::query()->findOrFail((int) $dishId));

while (microtime(true) < (float) $startAt) {
    usleep(100);
}

try {
    $app->make(CheckoutService::class)->placeOrder(['customer_name' => 'Guest', 'customer_email' => 'guest@example.com'], $date, $time);
    echo 'placed';
} catch (ShopException) {
    echo 'refused';
}
