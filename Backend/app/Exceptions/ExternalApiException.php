<?php

namespace App\Exceptions;

use Exception;

class ExternalApiException extends Exception
{
     public static function requestFailed(string $message = 'External API request failed'): self
    {
        return new self($message, 500);
    }
}
