<?php

namespace App\Core\Domain\DTO;

class DataResult
{
    public bool $success;
    public $data;
    public string $message;
    public int $http_code;

    public function __construct(bool $success, $data = null, string $message, int $http_code )
    {
        $this->success = $success;
        $this->data = $data ?? null;
        $this->message = $message ?? null;
        $this->http_code = $http_code ?? null;
    }
}
