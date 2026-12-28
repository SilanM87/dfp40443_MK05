<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: public/book.php
 * Description: Booking form and server-side validation.
 */
require_once __DIR__ . '/../src/bootstrap.php';

use CourtBook\Booking;
use CourtBook\Security;

$title = 'Tempah Gelanggang';
$errors = [];
$values = [
    'courtId' => 0,
    'date' => date('Y-m-d'),
    'startTime' => '09:00',
    'hours' => 1,
];

// Court from the link, or from the preference cookie (part d).
if (isset($_GET['courtId'])) {
    $values['courtId'] = (int) $_GET['courtId'];
} elseif (isset($_COOKIE['preferredCourt'])) {
    $values['courtId'] = (int) $_COOKIE['preferredCourt'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::checkToken($_POST['token'] ?? '');

    $result = Booking::validate($_POST, $courtRepository);
    $errors = $result['errors'];
    $values = $result['values'];

    if (count($errors) === 0) {
        $court = $courtRepository->find($values['courtId']);
        $fee = Booking::fee($court, $values['hours']);

        $cart->add([
            'courtId' => $values['courtId'],
            'courtName' => $court['name'],
            'date' => $values['date'],
            'startTime' => $values['startTime'],
            'hours' => $values['hours'],
            'fee' => $fee,
        ]);

        // Remember this court for 30 days.
        setcookie('preferredCourt', $values['courtId'], time() + (30 * 24 * 60 * 60), '/');

        flash('Tempahan ditambah ke troli.');
        redirect('cart.php');
    }
}

require __DIR__ . '/../views/header.php';
?>
<h1 class="h3 mb-3">Tempah Gelanggang</h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= Security::escape($error) ?></div>
<?php endforeach; ?>

<form method="post" class="card card-body shadow-sm col-lg-8">
    <input type="hidden" name="token" value="<?= Security::escape(Security::csrfToken()) ?>">

    <div class="mb-3">
        <label class="form-label" for="courtId">Gelanggang</label>
        <select class="form-select" id="courtId" name="courtId">
            <option value="">-- Pilih --</option>
            <?php foreach ($courtRepository->all() as $id => $court): ?>
                <option value="<?= $id ?>" <?= $values['courtId'] === $id ? 'selected' : '' ?>>
                    <?= Security::escape($court['name']) ?> (RM <?= number_format($court['ratePerHour'], 2) ?>/jam)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label" for="date">Tarikh</label>
        <input class="form-control" type="date" id="date" name="date"
               value="<?= Security::escape($values['date']) ?>">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="startTime">Masa mula</label>
            <select class="form-select" id="startTime" name="startTime">
                <?php for ($hour = 8; $hour <= 22; $hour++): ?>
                    <?php $time = sprintf('%02d:00', $hour); ?>
                    <option value="<?= $time ?>" <?= $values['startTime'] === $time ? 'selected' : '' ?>>
                        <?= $time ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="hours">Bilangan jam</label>
            <input class="form-control" type="number" id="hours" name="hours"
                   min="1" max="8" value="<?= $values['hours'] > 0 ? $values['hours'] : '' ?>">
        </div>
    </div>

    <button class="btn btn-primary">Tambah ke troli</button>
</form>

<?php require __DIR__ . '/../views/footer.php'; ?>
