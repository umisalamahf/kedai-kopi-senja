<?php

namespace App\Exceptions;

use RuntimeException;

class PesananDitolakException extends RuntimeException
{
    public function __construct(string $pesan, public int $status = 422)
    {
        parent::__construct($pesan);
    }
}
