<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = '';
    public string $fromName   = '';
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     */
    public string $protocol = 'smtp';

    /**
     * The server path to Sendmail.
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Address
     */
    public string $SMTPHost = '';

    /**
     * SMTP Username
     */
    public string $SMTPUser = '';

    /**
     * SMTP Password
     */
    public string $SMTPPass = '';

    /**
     * SMTP Port
     */
    public int $SMTPPort = 587;

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 30;

    /**
     * Enable persistent SMTP connections
     */
    public bool $SMTPKeepAlive = false;

    /**
     * SMTP Encryption. Either tls or ssl
     */
    public string $SMTPCrypto = 'tls';

    public function __construct()
    {
        parent::__construct();
        $this->protocol = (string) (env('email.protocol') ?: $this->protocol);
        $this->SMTPHost = (string) (env('email.SMTPHost') ?: $this->SMTPHost);
        $this->SMTPUser = (string) (env('email.SMTPUser') ?: $this->SMTPUser);
        $this->SMTPPass = (string) (env('email.SMTPPass') ?: $this->SMTPPass);
        $this->SMTPPort = (int) (env('email.SMTPPort') ?: $this->SMTPPort);
        $this->SMTPTimeout = (int) (env('email.SMTPTimeout') ?: $this->SMTPTimeout);
        $this->SMTPCrypto = (string) (env('email.SMTPCrypto') ?: $this->SMTPCrypto);
        $this->fromEmail = (string) (env('email.fromEmail') ?: $this->fromEmail);
        $this->fromName = (string) (env('email.fromName') ?: $this->fromName);
        $this->mailType = (string) (env('email.mailType') ?: $this->mailType);
        $this->charset = (string) (env('email.charset') ?: $this->charset);
    }

    /**
     * Enable word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    public $mailType = 'html';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'UTF-8';

    /**
     * Whether to validate the email address
     */
    public bool $validate = false;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;
}
