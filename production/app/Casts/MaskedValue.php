<?php

namespace App\Casts;

use JsonSerializable;
use Stringable;

class MaskedValue implements Stringable, JsonSerializable
{
    protected ?string $raw;
    protected string $masked;

    public function __construct(?string $raw, string $masked)
    {
        $this->raw = $raw;
        $this->masked = $masked;
    }

    /**
     * Dapatkan nilai asli / unmasked (untuk pengiriman WA/SMS atau form edit)
     */
    public function raw(): ?string
    {
        return $this->raw;
    }

    /**
     * Dapatkan nilai tersensor / masked (ISO 27701 & UU PDP No. 27/2022)
     */
    public function masked(): string
    {
        return $this->masked;
    }

    /**
     * Dapatkan digit angka bersih untuk link wa.me
     */
    public function cleanDigits(): string
    {
        return preg_replace('/[^0-9]/', '', $this->raw ?? '');
    }

    /**
     * Evaluasi otomatis sebagai string tersensor saat dirender di Blade / Stringable
     */
    public function __toString(): string
    {
        return $this->masked;
    }

    /**
     * Serialisasi JSON otomatis tersensor untuk API / frontend
     */
    public function jsonSerialize(): mixed
    {
        return $this->masked;
    }
}
