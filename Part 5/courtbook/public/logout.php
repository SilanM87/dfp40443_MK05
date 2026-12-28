<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: public/logout.php
 * Description: Logs the user out (POST request with token).
 */
require_once __DIR__ . '/../src/bootstrap.php';

use CourtBook\Auth;
use CourtBook\Security;

// Logout changes the session, so it must be a POST with a token.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Kaedah tidak dibenarkan.');
}

Security::checkToken($_POST['token'] ?? '');
Auth::logout();
redirect('index.php');
