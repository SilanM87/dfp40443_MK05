<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/CourtBook/Auth.php
 * Description: Login, logout and current-user helpers.
 */

namespace CourtBook;

class Auth
{
    private $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    // Check the e-mail and password, then log the user in.
    public function attempt($email, $password)
    {
        $email = strtolower(trim($email));

        if (!isset($this->users[$email])) {
            return false;
        }

        $user = $this->users[$email];
        if (!password_verify($password, $user['passwordHash'])) {
            return false;
        }

        // New session id after login (part f).
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'email' => $email,
            'name' => $user['name'],
        ];
        unset($_SESSION['csrfToken']);
        return true;
    }

    // The logged-in user, or null.
    public static function user()
    {
        if (isset($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        return null;
    }

    public static function check()
    {
        return isset($_SESSION['user']);
    }

    // Clear the session and remove the session cookie.
    public static function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
