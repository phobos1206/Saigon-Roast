<?php

namespace App\Exceptions;

use RuntimeException;

/** Business-rule failure during checkout (empty cart, no stock, bad coupon...). Message is safe to show. */
class CheckoutException extends RuntimeException
{
}
