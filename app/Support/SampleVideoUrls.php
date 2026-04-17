<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Public HTTPS sample MP4s for seeds, factories, and demos (no API keys).
 */
final class SampleVideoUrls
{
    /** @var list<string> */
    public const URLS = [
        'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
    ];

    public static function random(): string
    {
        return fake()->randomElement(self::URLS);
    }

    /**
     * Stable pick for deterministic tests (e.g. by lesson id).
     */
    public static function forIndex(int $index): string
    {
        $urls = self::URLS;

        return $urls[$index % count($urls)];
    }
}
