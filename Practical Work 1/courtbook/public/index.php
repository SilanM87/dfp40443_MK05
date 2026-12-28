<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: public/index.php
 * Description: Shows the court list.
 */
require_once __DIR__ . '/../src/bootstrap.php';

use CourtBook\Security;

$title = 'Senarai Gelanggang';
require __DIR__ . '/../views/header.php';
?>
<h1 class="h3 mb-3">Senarai Gelanggang</h1>
<p class="text-muted">Pilih gelanggang dan tempah mengikut jam. Yuran dikira daripada kadar sejam.</p>

<div class="row g-3">
    <?php foreach ($courtRepository->all() as $id => $court): ?>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5"><?= Security::escape($court['name']) ?></h2>
                    <p class="mb-1">Jenis: <?= Security::escape($court['type']) ?></p>
                    <p class="mb-3">Kadar: RM <?= number_format($court['ratePerHour'], 2) ?> / jam</p>
                    <a class="btn btn-primary" href="book.php?courtId=<?= $id ?>">Tempah</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
