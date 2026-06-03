<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Reviews;

final class ReviewInput
{
    public int $productId;
    public string $reviewerName;
    public string $email;
    public string $content;
    public int $rating;
    public bool $approved;
    public bool $verified;
    public string $dateGmt;

    private function __construct() {}

    public static function fromArray(array $raw, ?int $fallbackProductId = null): self
    {
        $self = new self();

        $self->productId = isset($raw['product_id']) ? absint($raw['product_id']) : (int)($fallbackProductId ?? 0);

        $name = $raw['reviewer_name'] ?? $raw['name'] ?? $raw['author'] ?? '';
        $self->reviewerName = sanitize_text_field((string)$name);

        $self->email = isset($raw['email']) ? sanitize_email((string)$raw['email']) : '';

        $content = $raw['content'] ?? $raw['review'] ?? $raw['comment'] ?? '';
        $self->content = wp_kses_post((string)$content);

        $rating = (int)($raw['rating'] ?? 0);
        $self->rating = max(1, min(5, $rating));

        $self->approved = self::boolish($raw['approved'] ?? true, true);
        $self->verified = self::boolish($raw['verified'] ?? true, true);

        $dateRaw = $raw['date'] ?? $raw['date_gmt'] ?? $raw['created_at'] ?? null;
        $self->dateGmt = self::normalizeDate($dateRaw);

        return $self;
    }

    private static function boolish($value, bool $default): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value)) {
            return $value !== 0;
        }
        if (is_string($value)) {
            $v = strtolower(trim($value));
            if ($v === '') {
                return $default;
            }
            return in_array($v, ['1', 'true', 'yes', 'on'], true);
        }
        return $default;
    }

    private static function normalizeDate($raw): string
    {
        if (is_string($raw) && $raw !== '') {
            $ts = strtotime($raw);
            if ($ts !== false) {
                return gmdate('Y-m-d H:i:s', $ts);
            }
        }
        return (string)current_time('mysql', true);
    }
}
