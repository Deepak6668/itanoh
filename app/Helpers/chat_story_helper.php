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

if (!function_exists('itanoh_story_chat_html')) {
    /**
     * Instagram-style story reply/share bubble HTML (already escaped).
     */
    function itanoh_story_chat_html(?string $storedMsg): ?string
    {
        $data = itanoh_story_chat_parse($storedMsg);
        if ($data === null) {
            return null;
        }
        $thumbUrl = htmlspecialchars(itanoh_story_chat_thumb_url((string) $data['thumb']), ENT_QUOTES, 'UTF-8');
        $owner = htmlspecialchars(ucfirst((string) $data['owner']), ENT_QUOTES, 'UTF-8');
        $text = htmlspecialchars((string) $data['text'], ENT_QUOTES, 'UTF-8');
        $isShare = ($data['k'] === 'share');
        $label = $isShare ? 'Sent a story' : 'Replied to story';
        if ($owner !== '') {
            $label = $isShare
                ? 'Sent ' . $owner . "'s story"
                : 'Replied to ' . $owner . "'s story";
        }
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        if (($data['type'] ?? '') === 'text' && (string) $data['thumb'] === '') {
            $media = '<div class="itanoh-chat-story-preview itanoh-chat-story-preview-text"><i class="bi bi-fonts"></i></div>';
        } else {
            $media = '<div class="itanoh-chat-story-preview"><img src="' . $thumbUrl . '" alt=""></div>';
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
    function itanoh_format_chat_msg_html(?string $storedMsg): string
    {
        $storyHtml = itanoh_story_chat_html($storedMsg);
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
