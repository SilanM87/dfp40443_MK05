<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/CourtBook/Security.php
 * Description: Escapes text before printing it in HTML.
 */

namespace CourtBook;

class Security
{
    // Escape text before printing it in HTML.
    public static function escape($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }

    // One random token for the whole session.
    public static function csrfToken()
    {
        if (!isset($_SESSION['csrfToken'])) {
            $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrfToken'];
    }

    // Stop the request if the token is missing or wrong.
    public static function checkToken($token)
    {
        if (!isset($token) || !hash_equals(self::csrfToken(), $token)) {
            http_response_code(403);
            exit('Permintaan tidak sah.');
        }
    }
}
