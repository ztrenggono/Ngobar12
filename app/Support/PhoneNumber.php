<?php

namespace App\Support;

// Helper buat nyeragamin nomor telepon ke format +62.
class PhoneNumber
{
    public static function normalize(?string $value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return '+62'.$digits;
    }

    public static function national(?string $value): string
    {
        return substr(self::normalize($value), 3);
    }
}
