<?php

namespace App\Support;

class CodeGenerator
{
    public static function make(string $prefix, string $class, string $column = 'code'): string
    {
        do {
            $code = strtoupper($prefix).date('ymd').str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while ($class::query()->where($column, $code)->exists());

        return $code;
    }
}
