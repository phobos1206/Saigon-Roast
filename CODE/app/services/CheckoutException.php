<?php

/** A business-rule failure during checkout (empty cart, no stock, bad coupon...). The message is safe to show. */
class CheckoutException extends RuntimeException
{
}
