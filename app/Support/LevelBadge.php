<?php

declare(strict_types=1);

namespace App\Support;

final class LevelBadge
{
    /**
     * Tailwind classes for assessment colour mapping (Beginner → Expert).
     */
    public static function classes(?string $levelName): string
    {
        return match (strtolower((string) $levelName)) {
            'beginner' => 'border border-emerald-200 bg-emerald-50 text-emerald-800',
            'intermediate' => 'border border-amber-200 bg-amber-50 text-amber-900',
            'advanced' => 'border border-orange-200 bg-orange-50 text-orange-900',
            'expert' => 'border border-red-200 bg-red-50 text-red-900',
            default => 'border border-gray-200 bg-gray-50 text-gray-800',
        };
    }
}
