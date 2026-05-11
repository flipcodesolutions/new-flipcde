<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    public const PLATFORM_WEB = 'web';

    public const PLATFORM_MOBILE = 'mobile';

    public const PLATFORM_BOTH = 'both';

    private const DB_LABEL_WEB = 'Web';

    private const DB_LABEL_MOBILE = 'Mobile';

    /** @return list<string> */
    public static function platformKeys(): array
    {
        return [self::PLATFORM_WEB, self::PLATFORM_MOBILE, self::PLATFORM_BOTH];
    }

    /** @param  list<mixed>  $items */
    private static function platformKeyFromDbArray(array $items): ?string
    {
        $hasWeb = false;
        $hasMobile = false;
        foreach ($items as $item) {
            if (! is_string($item)) {
                continue;
            }
            $n = strtolower(trim($item));
            if ($n === 'web') {
                $hasWeb = true;
            }
            if ($n === 'mobile') {
                $hasMobile = true;
            }
        }
        if ($hasWeb && $hasMobile) {
            return self::PLATFORM_BOTH;
        }
        if ($hasWeb) {
            return self::PLATFORM_WEB;
        }
        if ($hasMobile) {
            return self::PLATFORM_MOBILE;
        }

        return null;
    }

    /** Filter key for visitor portfolio (web | mobile | both). */
    public function visitorPlatformFilter(): string
    {
        $p = $this->platform;

        return in_array($p, self::platformKeys(), true) ? $p : self::PLATFORM_WEB;
    }

    public function platformLabel(): string
    {
        return match ($this->platform) {
            self::PLATFORM_MOBILE => 'Mobile',
            self::PLATFORM_BOTH => 'Web & Mobile',
            default => 'Web',
        };
    }

    /**
     * Store as JSON arrays in the database: ["Web"], ["Mobile"], or ["Web","Mobile"].
     * App layer continues to use web | mobile | both.
     */
    protected function platform(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if ($value === null || $value === '') {
                    return null;
                }
                $trimmed = trim($value);
                if (in_array($trimmed, self::platformKeys(), true)) {
                    return $trimmed;
                }
                $decoded = json_decode($trimmed, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $key = self::platformKeyFromDbArray($decoded);
                    if ($key !== null) {
                        return $key;
                    }
                }
                $decodedScalar = json_decode($trimmed, false);
                if (json_last_error() === JSON_ERROR_NONE && is_string($decodedScalar)) {
                    $lower = strtolower($decodedScalar);
                    if (in_array($lower, self::platformKeys(), true)) {
                        return $lower;
                    }
                }

                return null;
            },
            set: function (?string $value) {
                if ($value === null || $value === '') {
                    return null;
                }
                if (! in_array($value, self::platformKeys(), true)) {
                    return $value;
                }

                $payload = match ($value) {
                    self::PLATFORM_WEB => [self::DB_LABEL_WEB],
                    self::PLATFORM_MOBILE => [self::DB_LABEL_MOBILE],
                    self::PLATFORM_BOTH => [self::DB_LABEL_WEB, self::DB_LABEL_MOBILE],
                };

                return json_encode($payload);
            }
        );
    }

    protected $fillable = [
        'title',
        'status',
        'image',
        'image_mobile',
        'image_seo',
        'image_social_media',
        'detail',
        'detail_mobile',
        'detail_seo',
        'detail_social_media',
        'platform',
    ];
}
