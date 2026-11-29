<?php

namespace App\Casts;

use App\Helpers\DataMasker;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class MaskedPhone implements CastsAttributes
{
    /**
     * Cast the given value.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        return new MaskedValue((string) $value, DataMasker::phone((string) $value));
    }

    /**
     * Prepare the given value for storage.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value instanceof MaskedValue) {
            return $value->raw();
        }

        // Jika user mengirimkan kembali nilai tersensor dengan bintang, pertahankan nilai asli dari database
        if (is_string($value) && str_contains($value, '*')) {
            return $attributes[$key] ?? $value;
        }

        return $value;
    }
}
