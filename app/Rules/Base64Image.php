<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class Base64Image implements ValidationRule
{
    protected int $maxSize; // in bytes

    public function __construct(int $maxSizeInKB = 2048)
    {
        $this->maxSize = $maxSizeInKB * 1024;
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (! preg_match('/^data:([a-zA-Z0-9\/.+-]+);base64,/', $value, $matches)) {
            $fail('The :attribute must be a valid base64 image.', null);

            return;
        }

        $mime = $matches[1];
        $allowed = ['image/png', 'image/jpeg', 'image/gif'];

        if (! in_array($mime, $allowed, true)) {
            $fail('The :attribute must be a valid image format e.g PNG, JPG and GIF.', null);

            return;
        }

        $data = substr($value, strpos($value, ',') + 1);
        $decoded = base64_decode($data, true);

        if ($decoded === false) {
            $fail('The :attribute contains invalid base64 data.', null);

            return;
        }

        if (strlen($decoded) > $this->maxSize) {
            $fail('The :attribute may not be greater than '.($this->maxSize / 1024).' KB.', null);

            return;
        }
    }
}
