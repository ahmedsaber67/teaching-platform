<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a payment gateway is missing credentials, unreachable, or the
 * integration point is not implemented yet. Checkout catches it and shows the
 * message instead of silently pretending the payment happened.
 */
class PaymentGatewayException extends RuntimeException
{
}
