<?php

if (!function_exists('itanoh_story_chat_encode')) {
    /**
     * Encode a story reply/share payload for the messge.msg column (base64 of tagged JSON).
     */
    function itanoh_story_chat_encode(string $kind, array $payload): string
    {
        $kind = ($kind === 'share') ? 'share' : 'reply';
        $data = [
            'k' => $kind,
            'sid' => (int) ($payload['story_id'] ?? 0),
            'thumb' => (string) ($payload['thumb'] ?? ''),
            'owner' => (string) ($payload['owner'] ?? ''),
            'owner_id' => (int) ($payload['owner_id'] ?? 0),
            'text' => (string) ($payload['text'] ?? ''),
            'type' => (string) ($payload['type'] ?? 'image'),
            'exp' => (string) ($payload['expires_at'] ?? ''),
        ];
        return base64_encode('[[ITANOH_STORY]]' . json_encode($data, JSON_UNESCAPED_UNICODE));
    }
}

if (!function_exists('itanoh_story_chat_parse')) {
    /**
     * @return array<string,mixed>|null
     */
    function itanoh_story_chat_parse(?string $storedMsg): ?array
    {
        if ($storedMsg === null || $storedMsg === '') {
            return null;
        }
        $decoded = base64_decode($storedMsg, true);
        if ($decoded === false) {
            $decoded = (string) $storedMsg;
        }
        if (strpos($decoded, '[[ITANOH_STORY]]') !== 0) {
            // Legacy plain reply text
            if (strpos($decoded, '📸 Replied to your story:') === 0) {
                return [
                    'k' => 'reply',
                    'sid' => 0,
                    'thumb' => '',
                    'owner' => '',
                    'owner_id' => 0,
                    'text' => trim(substr($decoded, strlen('📸 Replied to your story:'))),
                    'type' => 'image',
                    'exp' => '',
                    'legacy' => 1,
                ];
            }
            return null;
        }
        $json = substr($decoded, strlen('[[ITANOH_STORY]]'));
        $data = json_decode($json, true);
        if (!is_array($data)) {
            return null;
        }
        return [
            'k' => (($data['k'] ?? '') === 'share') ? 'share' : 'reply',
            'sid' => (int) ($data['sid'] ?? 0),
            'thumb' => (string) ($data['thumb'] ?? ''),
            'owner' => (string) ($data['owner'] ?? ''),
            'owner_id' => (int) ($data['owner_id'] ?? 0),
            'text' => (string) ($data['text'] ?? ''),
            'type' => (string) ($data['type'] ?? 'image'),
            'exp' => (string) ($data['exp'] ?? ''),
            'legacy' => 0,
        ];
    }
}

if (!function_exists('itanoh_story_chat_thumb_url')) {
    function itanoh_story_chat_thumb_url(string $thumb): string
    {
        $thumb = trim($thumb);
        if ($thumb === '') {
            return rtrim(base_url(), '/') . '/assets/images/user.jpg';
        }
        if (preg_match('#^https?://#i', $thumb)) {
            return $thumb;
        }
        return rtrim(base_url(), '/') . '/' . ltrim($thumb, '/');
    }
}

if (!function_exists('itanoh_ensure_story_removed_table')) {
    function itanoh_ensure_story_removed_table($db = null): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db = $db ?: db_connect();
        $db->query("CREATE TABLE IF NOT EXISTS story_removed (
            story_id INT UNSIGNED NOT NULL PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL DEFAULT 0,
            reason VARCHAR(20) NOT NULL DEFAULT 'deleted',
            expires_at DATETIME NULL DEFAULT NULL,
            removed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $ready = true;
    }
}

if (!function_exists('itanoh_story_mark_removed')) {
    /**
     * Remember why a story disappeared so chat can explain it later.
     */
    function itanoh_story_mark_removed($story, string $reason = 'deleted'): void
    {
        if (empty($story) || empty($story->id)) {
            return;
        }
        $reason = ($reason === 'expired') ? 'expired' : 'deleted';
        $db = db_connect();
        itanoh_ensure_story_removed_table($db);
        $expiresAt = !empty($story->expires_at) ? (string) $story->expires_at : null;
        $db->query(
            'INSERT INTO story_removed (story_id, user_id, reason, expires_at, removed_at)
             VALUES (' . (int) $story->id . ', ' . (int) ($story->user_id ?? 0) . ', ' . $db->escape($reason) . ', '
            . ($expiresAt ? $db->escape($expiresAt) : 'NULL') . ', ' . $db->escape(date('Y-m-d H:i:s')) . ')
             ON DUPLICATE KEY UPDATE reason=VALUES(reason), expires_at=VALUES(expires_at), removed_at=VALUES(removed_at)'
        );
    }
}

if (!function_exists('itanoh_story_chat_file_exists')) {
    function itanoh_story_chat_file_exists(string $thumb): bool
    {
        $thumb = trim($thumb);
        if ($thumb === '') {
            return false;
        }
        if (preg_match('#^https?://#i', $thumb)) {
            return true;
        }
        $root = defined('FCPATH') ? FCPATH : (dirname(__DIR__, 2) . DIRECTORY_SEPARATOR);
        $path = rtrim($root, '/\\') . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($thumb, '/\\'));
        return is_file($path);
    }
}

if (!function_exists('itanoh_story_is_expired_row')) {
    function itanoh_story_is_expired_row($story): bool
    {
        $now = time();
        if (!empty($story->expires_at) && strtotime((string) $story->expires_at) <= $now) {
            return true;
        }
        if (!empty($story->created_at) && strtotime((string) $story->created_at) <= strtotime('-24 hours')) {
            return true;
        }
        return false;
    }
}

if (!function_exists('itanoh_story_chat_status')) {
    /**
     * @return array{available:bool,reason:string,thumb:string,type:string}
     */
    function itanoh_story_chat_status(array $data, ?string $submitDate = null): array
    {
        static $storyCache = [];
        static $removedCache = [];

        $sid = (int) ($data['sid'] ?? 0);
        $thumb = (string) ($data['thumb'] ?? '');
        $type = (string) ($data['type'] ?? 'image');
        $exp = trim((string) ($data['exp'] ?? ''));
        $now = time();

        $unavailable = static function (string $reason) use ($thumb, $type): array {
            return [
                'available' => false,
                'reason' => $reason,
                'thumb' => $thumb,
                'type' => $type,
            ];
        };

        if ($sid > 0) {
            if (!array_key_exists($sid, $storyCache)) {
                $db = db_connect();
                $storyCache[$sid] = $db->query(
                    'SELECT id, user_id, type, content, thumbnail, created_at, expires_at FROM stories WHERE id=' . $sid . ' LIMIT 1'
                )->getRow();
            }
            $story = $storyCache[$sid];
            if (!empty($story)) {
                if (itanoh_story_is_expired_row($story)) {
                    return $unavailable('expired');
                }
                $media = itanoh_story_media_thumb($story);
                $liveThumb = (string) ($media['thumb'] ?? $thumb);
                $liveType = (string) ($media['type'] ?? $type);
                if ($liveType !== 'text' && $liveThumb !== '' && !itanoh_story_chat_file_exists($liveThumb)) {
                    return $unavailable('unavailable');
                }
                return [
                    'available' => true,
                    'reason' => 'ok',
                    'thumb' => $liveThumb,
                    'type' => $liveType,
                ];
            }

            if (!array_key_exists($sid, $removedCache)) {
                $db = db_connect();
                itanoh_ensure_story_removed_table($db);
                $removedCache[$sid] = $db->query(
                    'SELECT story_id, reason, expires_at FROM story_removed WHERE story_id=' . $sid . ' LIMIT 1'
                )->getRow();
            }
            $removed = $removedCache[$sid];
            if (!empty($removed)) {
                $reason = ((string) $removed->reason === 'expired') ? 'expired' : 'deleted';
                if ($reason === 'deleted' && !empty($removed->expires_at) && strtotime((string) $removed->expires_at) <= $now) {
                    $reason = 'expired';
                }
                return $unavailable($reason);
            }
        }

        if ($exp !== '' && strtotime($exp) !== false) {
            return $unavailable(strtotime($exp) <= $now ? 'expired' : 'deleted');
        }

        if ($submitDate) {
            $submitTs = strtotime($submitDate);
            if ($submitTs && ($submitTs + 86400) <= $now) {
                return $unavailable('expired');
            }
        }

        if ($type !== 'text' && $thumb !== '' && itanoh_story_chat_file_exists($thumb) && $sid < 1) {
            return [
                'available' => true,
                'reason' => 'ok',
                'thumb' => $thumb,
                'type' => $type,
            ];
        }

        if ($sid > 0 || $thumb !== '' || !empty($data['legacy'])) {
            if ($submitDate) {
                $submitTs = strtotime($submitDate);
                if ($submitTs && ($submitTs + 86400) > $now) {
                    return $unavailable('deleted');
                }
            }
            return $unavailable('unavailable');
        }

        return [
            'available' => true,
            'reason' => 'ok',
            'thumb' => $thumb,
            'type' => $type,
        ];
    }
}

if (!function_exists('itanoh_story_chat_unavailable_text')) {
    function itanoh_story_chat_unavailable_text(string $reason, string $owner = ''): string
    {
        $owner = trim($owner);
        if ($reason === 'expired') {
            return 'Cette story a expiré après 24 heures';
        }
        if ($reason === 'deleted') {
            return $owner !== ''
                ? ucfirst($owner) . ' a supprimé cette story'
                : 'Cette story a été supprimée';
        }
        return 'Cette story n\'est plus disponible';
    }
}

if (!function_exists('itanoh_story_chat_html')) {
    /**
     * Instagram-style story reply/share bubble HTML (already escaped).
     */
    function itanoh_story_chat_html(?string $storedMsg, ?string $submitDate = null): ?string
    {
        $data = itanoh_story_chat_parse($storedMsg);
        if ($data === null) {
            return null;
        }
        $status = itanoh_story_chat_status($data, $submitDate);
        $ownerRaw = (string) $data['owner'];
        $owner = htmlspecialchars(ucfirst($ownerRaw), ENT_QUOTES, 'UTF-8');
        $text = htmlspecialchars((string) $data['text'], ENT_QUOTES, 'UTF-8');
        $isShare = ($data['k'] === 'share');
        $label = $isShare ? 'Sent a story' : 'Replied to story';
        if ($owner !== '') {
            $label = $isShare
                ? 'Sent ' . $owner . "'s story"
                : 'Replied to ' . $owner . "'s story";
        }
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

        if (!empty($status['available'])) {
            $thumbUrl = htmlspecialchars(itanoh_story_chat_thumb_url((string) $status['thumb']), ENT_QUOTES, 'UTF-8');
            if (($status['type'] ?? '') === 'text' && (string) $status['thumb'] === '') {
                $media = '<div class="itanoh-chat-story-preview itanoh-chat-story-preview-text"><i class="bi bi-fonts"></i></div>';
            } else {
                $media = '<div class="itanoh-chat-story-preview"><img src="' . $thumbUrl . '" alt=""></div>';
            }
        } else {
            $goneText = htmlspecialchars(
                itanoh_story_chat_unavailable_text((string) $status['reason'], $ownerRaw),
                ENT_QUOTES,
                'UTF-8'
            );
            $icon = ((string) $status['reason'] === 'expired') ? 'bi-clock-history' : 'bi-eye-slash';
            $media = '<div class="itanoh-chat-story-preview is-unavailable"><i class="bi ' . $icon . '"></i><span>' . $goneText . '</span></div>';
            $safeLabel = htmlspecialchars(
                $isShare ? 'Story indisponible' : 'Réponse à une story',
                ENT_QUOTES,
                'UTF-8'
            );
        }

        // Instagram-style: story preview on top, reply text below (not overlaid).
        $html = '<div class="itanoh-chat-story-wrap">'
            . $media
            . '<div class="itanoh-chat-story-meta">' . $safeLabel . '</div>';
        if (!$isShare && $text !== '') {
            $html .= '<div class="itanoh-chat-story-msg">' . $text . '</div>';
        }
        $html .= '</div>';
        return $html;
    }
}

if (!function_exists('itanoh_story_chat_preview')) {
    /**
     * Short preview for chat list rows.
     */
    function itanoh_story_chat_preview(?string $storedMsg): ?string
    {
        $data = itanoh_story_chat_parse($storedMsg);
        if ($data === null) {
            return null;
        }
        if (($data['k'] ?? '') === 'share') {
            return 'Sent a story';
        }
        $text = trim((string) ($data['text'] ?? ''));
        if ($text !== '') {
            return 'Story reply: ' . $text;
        }
        return 'Replied to a story';
    }
}

if (!function_exists('itanoh_format_chat_msg_html')) {
    /**
     * Render a chat message body (story card or escaped plain text).
     */
    function itanoh_format_chat_msg_html(?string $storedMsg, ?string $submitDate = null): string
    {
        $storyHtml = itanoh_story_chat_html($storedMsg, $submitDate);
        if ($storyHtml !== null) {
            return $storyHtml;
        }
        $decoded = base64_decode((string) $storedMsg, true);
        if ($decoded === false) {
            $decoded = (string) $storedMsg;
        }
        return htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('itanoh_format_chat_msg_preview')) {
    function itanoh_format_chat_msg_preview(?string $storedMsg): string
    {
        $preview = itanoh_story_chat_preview($storedMsg);
        if ($preview !== null) {
            return htmlspecialchars($preview, ENT_QUOTES, 'UTF-8');
        }
        $decoded = base64_decode((string) $storedMsg, true);
        if ($decoded === false) {
            $decoded = (string) $storedMsg;
        }
        $decoded = trim(strip_tags($decoded));
        if (mb_strlen($decoded) > 80) {
            $decoded = mb_substr($decoded, 0, 80) . '…';
        }
        return htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('itanoh_story_media_thumb')) {
    /**
     * Relative media path suitable for story chat cards.
     */
    function itanoh_story_media_thumb(object $story): array
    {
        $type = (string) ($story->type ?? 'image');
        $thumb = '';
        if ($type === 'video') {
            $thumb = (string) (!empty($story->thumbnail) ? $story->thumbnail : ($story->content ?? ''));
        } elseif ($type === 'image') {
            $thumb = (string) ($story->content ?? '');
        }
        return ['type' => $type, 'thumb' => $thumb];
    }
}
