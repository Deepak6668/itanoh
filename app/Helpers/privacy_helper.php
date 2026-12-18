<?php

/**
 * Account privacy helpers.
 * Default: public. Private accounts are only visible (feed/search/stories)
 * to the owner and accepted friends. Story audience controls come later.
 */

if (!function_exists('itanoh_ensure_account_privacy_column')) {
    function itanoh_ensure_account_privacy_column($db = null): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $db = $db ?: db_connect();
        try {
            if (method_exists($db, 'fieldExists')) {
                if (!$db->fieldExists('account_privacy', 'users')) {
                    $db->query("ALTER TABLE `users` ADD COLUMN `account_privacy` VARCHAR(20) NOT NULL DEFAULT 'public' AFTER `account_status`");
                }
            } else {
                $check = $db->query("SHOW COLUMNS FROM `users` LIKE 'account_privacy'")->getRow();
                if (empty($check)) {
                    $db->query("ALTER TABLE `users` ADD COLUMN `account_privacy` VARCHAR(20) NOT NULL DEFAULT 'public' AFTER `account_status`");
                }
            }
        } catch (\Throwable $e) {
            // ignore race / already exists
        }
        $done = true;
    }
}

if (!function_exists('itanoh_is_account_public')) {
    function itanoh_is_account_public($value): bool
    {
        $v = strtolower(trim((string) $value));
        return $v === '' || $v === 'public' || $v === '1';
    }
}

if (!function_exists('itanoh_normalize_privacy')) {
    function itanoh_normalize_privacy($value): string
    {
        return itanoh_is_account_public($value) ? 'public' : 'private';
    }
}

if (!function_exists('itanoh_visible_user_sql')) {
    /**
     * SQL fragment: viewer can see this user (self, public, or accepted friend).
     * $alias is the users table alias (e.g. "users" or "u").
     */
    function itanoh_visible_user_sql(int $viewerId, string $alias = 'users'): string
    {
        $viewerId = (int) $viewerId;
        $a = preg_replace('/[^a-zA-Z0-9_]/', '', $alias) ?: 'users';
        return '('
            .$a.'.user_id='.$viewerId
            ." OR COALESCE(".$a.".account_privacy,'public')='public'"
            .' OR '.$a.'.user_id IN ('
            .' SELECT IF(fr.request_by='.$viewerId.', fr.request_to, fr.request_by)'
            .' FROM friend_request fr'
            .' WHERE fr.request_status=1 AND (fr.request_by='.$viewerId.' OR fr.request_to='.$viewerId.')'
            .')'
            .')';
    }
}

if (!function_exists('itanoh_time_ago')) {
    /**
     * Relative time for posts. Avoids Canada/Central vs MySQL local skew
     * by comparing unix timestamps without mid-request timezone switches.
     */
    function itanoh_time_ago($datetime): string
    {
        if ($datetime === null || $datetime === '') {
            return 'just now';
        }
        if (is_numeric($datetime)) {
            $then = (int) $datetime;
        } else {
            $then = strtotime((string) $datetime);
        }
        if ($then === false || $then <= 0) {
            return 'just now';
        }
        $before = time() - $then;
        // TZ mismatch can push "future" — treat as just posted
        if ($before < 0) {
            $before = 0;
        }
        if ($before < 45) {
            return 'just now';
        }
        if ($before < 90) {
            return '1 min ago';
        }
        if ($before < 45 * 60) {
            return floor($before / 60).' min ago';
        }
        if ($before < 90 * 60) {
            return '1 hour ago';
        }
        if ($before < 24 * 3600) {
            $h = (int) floor($before / 3600);
            return $h.' '.($h === 1 ? 'hour' : 'hours').' ago';
        }
        if ($before < 48 * 3600) {
            return '1 day ago';
        }
        if ($before < 30 * 86400) {
            $d = (int) floor($before / 86400);
            return $d.' '.($d === 1 ? 'day' : 'days').' ago';
        }
        if ($before < 365 * 86400) {
            $m = (int) floor($before / (30 * 86400));
            return ($m <= 1 ? '1 month' : $m.' months').' ago';
        }
        $y = (int) floor($before / (365 * 86400));
        return ($y <= 1 ? '1 year' : $y.' years').' ago';
    }
}

if (!function_exists('itanoh_privacy_badge_html')) {
    function itanoh_privacy_badge_html($privacy): string
    {
        $isPublic = itanoh_is_account_public($privacy);
        if ($isPublic) {
            return '<span class="itanoh-public"><i class="bi bi-globe"></i> Public</span>';
        }
        return '<span class="itanoh-private"><i class="bi bi-lock-fill"></i> Private</span>';
    }
}

if (!function_exists('itanoh_now_datetime')) {
    /** Consistent wall-clock for DB writes (no mid-request TZ switch). */
    function itanoh_now_datetime(): string
    {
        return date('Y-m-d H:i:s');
    }
}
