<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * An action the customer or shop owner cannot do right now; the message is safe to show them.
 */
class ShopException extends RuntimeException {}
