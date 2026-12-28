<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/bootstrap.php
 * Description: Shared setup: session, data loading and helper functions.
 */

use CourtBook\Auth;
use CourtBook\Cart;
use CourtBook\CourtRepository;

// Shared setup for every page: settings, session, data and helper functions.

define('COURTBOOK_ROOT', __DIR__ . '/..');

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/CourtBook/Security.php';
require_once __DIR__ . '/CourtBook/CourtRepository.php';
require_once __DIR__ . '/CourtBook/Booking.php';
require_once __DIR__ . '/CourtBook/Cart.php';
require_once __DIR__ . '/CourtBook/Auth.php';

// The session cookie cannot be read by JavaScript (part f).
session_name('courtbookSession');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']),
]);
session_start();

// Log out after 20 minutes without activity (part f).
if (isset($_SESSION['lastActivity']) && time() - $_SESSION['lastActivity'] > 1200) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['flash'][] = [
        'message' => 'Sesi tamat selepas 20 minit tidak aktif. Sila log masuk semula.',
        'type' => 'warning',
    ];
}
$_SESSION['lastActivity'] = time();

// Load the arrays and the shared objects.
try {
    $courts = require COURTBOOK_ROOT . '/data/courts.php';
    $users = require COURTBOOK_ROOT . '/data/users.php';
    $courtRepository = new CourtRepository($courts);
    $auth = new Auth($users);
} catch (Throwable $error) {
    http_response_code(500);
    exit('Ralat: data tidak dapat dimuatkan.');
}

$cart = new Cart();
$currentUser = Auth::user();

// Move to another page.
function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

// Save a one-time message for the next page.
function flash($message, $type = 'success')
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

// Read and clear the saved messages.
function takeFlashes()
{
    $flashes = [];
    if (isset($_SESSION['flash'])) {
        $flashes = $_SESSION['flash'];
        unset($_SESSION['flash']);
    }
    return $flashes;
}
