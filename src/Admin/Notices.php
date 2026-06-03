<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Admin;

final class Notices
{
    private const TTL = 60;

    public function success(string $message): void
    {
        $this->push('success', [$message]);
    }

    public function error(string $message): void
    {
        $this->push('error', [$message]);
    }

    /** @param string[] $messages */
    public function errors(array $messages): void
    {
        $this->push('error', $messages);
    }

    public function render(): void
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return;
        }
        $key = $this->key($userId);
        $stored = get_transient($key);
        if (!is_array($stored) || !$stored) {
            return;
        }
        delete_transient($key);

        foreach ($stored as $bag) {
            $type = $bag['type'] === 'success' ? 'success' : 'error';
            foreach ($bag['messages'] as $msg) {
                printf(
                    '<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
                    esc_attr($type),
                    esc_html($msg)
                );
            }
        }
    }

    /** @param string[] $messages */
    private function push(string $type, array $messages): void
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return;
        }
        $key = $this->key($userId);
        $existing = get_transient($key);
        if (!is_array($existing)) {
            $existing = [];
        }
        $existing[] = ['type' => $type, 'messages' => $messages];
        set_transient($key, $existing, self::TTL);
    }

    private function key(int $userId): string
    {
        return 'wrc_notice_' . $userId;
    }
}
