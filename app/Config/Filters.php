<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
       'VisitorCountFilter' => \App\Filters\VisitorCountFilter::class, // Define the alias
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            'csrf',
            'VisitorCountFilter' => ['except' => [
                'add-post',
                'add-like',
                'get-post-likes',
                'add-comment',
                'add-comment-reaction',
                'add-story-reaction',
                'comment_from_ajax',
                'load_more_post',
                'profile-pic',
                'cover-pic',
                'update-login-time',
                'navdynamic',
                'notify',
                'msg-notification',
                'send-verify-mail',
                'get-verify-status',
                'show-chat',
                'show-notification',
            ]],
            // 'invalidchars',
        ],
        'after' => [
            // Debug toolbar is heavy — skip on AJAX/upload/hot endpoints.
            'toolbar' => ['except' => [
                'add-post',
                'add-like',
                'get-post-likes',
                'add-comment',
                'add-comment-reaction',
                'add-story-reaction',
                'comment_from_ajax',
                'load_more_post',
                'profile-pic',
                'cover-pic',
                'update-login-time',
                'navdynamic',
                'notify',
                'msg-notification',
                'send-verify-mail',
                'get-verify-status',
                'show-chat',
                'show-notification',
                'add-post',
                'forget-password',
                'dosignup',
                'dologin',
            ]],
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don’t expect could bypass the filter.
     */
    public array $methods = [
         'post' => ['csrf'],
    ];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [];
}
