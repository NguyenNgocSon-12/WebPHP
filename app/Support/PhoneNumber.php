<?php

namespace App\Support;

class PhoneNumber
{
    public const PATTERN = '/^0[0-9]{9}$/';

    public static function normalize(string $phone): string
    {
        // Chỉ bỏ dấu phân cách thông dụng; giữ chữ cái để validation từ chối.
        $phone = preg_replace('/[\s().-]+/', '', $phone) ?? '';

        if (str_starts_with($phone, '+84')) {
            return '0'.substr($phone, 3);
        }

        if (str_starts_with($phone, '84')) {
            return '0'.substr($phone, 2);
        }

        return $phone;
    }
}
