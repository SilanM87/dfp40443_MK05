<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: public/login.php
 * Description: Login form with a general error message.
 */
require_once __DIR__ . '/../src/bootstrap.php';

use CourtBook\Auth;
use CourtBook\Security;

$title = 'Log Masuk';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::checkToken($_POST['token'] ?? '');

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Masukkan alamat e-mel yang sah.';
    }

    if ($password === '') {
        $errors[] = 'Masukkan kata laluan.';
    }

    if (count($errors) === 0) {
        if ($auth->attempt($email, $password)) {
            flash('Selamat datang, ' . Auth::user()['name'] . '.');
            if ($cart->count() > 0) {
                redirect('cart.php');
            }
            redirect('index.php');
        }

        // Same message for a wrong e-mail and a wrong password.
        $errors[] = 'E-mel atau kata laluan salah.';
    }
}

if (Auth::check()) {
    redirect('index.php');
}

require __DIR__ . '/../views/header.php';
?>
<h1 class="h3 mb-3">Log Masuk</h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= Security::escape($error) ?></div>
<?php endforeach; ?>

<form method="post" class="card card-body shadow-sm col-lg-6">
    <input type="hidden" name="token" value="<?= Security::escape(Security::csrfToken()) ?>">

    <div class="mb-3">
        <label class="form-label" for="email">E-mel</label>
        <input class="form-control" type="text" id="email" name="email"
               value="<?= Security::escape($email) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="password">Kata laluan</label>
        <input class="form-control" type="password" id="password" name="password">
    </div>

    <button class="btn btn-primary">Log masuk</button>
</form>

<p class="text-muted mt-3 small">Akaun demo: ali@example.com / Password123!</p>

<?php require __DIR__ . '/../views/footer.php'; ?>
