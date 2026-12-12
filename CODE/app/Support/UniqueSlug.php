<?php

namespace App\Support;

use Illuminate\Support\Str;

class UniqueSlug
{
    /** Tạo slug không trùng: "Cà phê Robusta" -> ca-phe-robusta, trùng thì ca-phe-robusta-2... */
    public static function make(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
