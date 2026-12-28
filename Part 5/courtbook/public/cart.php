<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: public/cart.php
 * Description: Shows the session cart and checkout.
 */
require_once __DIR__ . '/../src/bootstrap.php';

use CourtBook\Auth;
use CourtBook\Security;

$title = 'Troli Tempahan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::checkToken($_POST['token'] ?? '');

    if (isset($_POST['remove'])) {
        $cart->remove((int) $_POST['remove']);
        flash('Item dibuang dari troli.', 'info');
        redirect('cart.php');
    }

    if (isset($_POST['checkout'])) {
        if (!Auth::check()) {
            flash('Sila log masuk untuk mengesahkan tempahan.', 'warning');
            redirect('login.php');
        }

        if ($cart->count() === 0) {
            flash('Troli kosong.', 'warning');
            redirect('cart.php');
        }

        // Keep the bookings in the session (no database).
        $total = $cart->total();
        foreach ($cart->items() as $item) {
            $_SESSION['bookings'][] = $item;
        }

        $cart->clear();
        flash('Tempahan disahkan. Jumlah: RM ' . number_format($total, 2) . '.');
        redirect('index.php');
    }
}

$items = $cart->items();
require __DIR__ . '/../views/header.php';
?>
<h1 class="h3 mb-3">Troli Tempahan</h1>

<?php if (count($items) === 0): ?>
    <div class="alert alert-info">Troli kosong. <a href="index.php">Pilih gelanggang</a>.</div>
<?php else: ?>
    <table class="table table-striped bg-white align-middle">
        <thead>
        <tr>
            <th>Gelanggang</th>
            <th>Tarikh</th>
            <th>Masa</th>
            <th>Jam</th>
            <th class="text-end">Yuran</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $index => $item): ?>
            <tr>
                <td><?= Security::escape($item['courtName']) ?></td>
                <td><?= Security::escape($item['date']) ?></td>
                <td><?= Security::escape($item['startTime']) ?></td>
                <td><?= $item['hours'] ?></td>
                <td class="text-end">RM <?= number_format($item['fee'], 2) ?></td>
                <td class="text-end">
                    <form method="post">
                        <input type="hidden" name="token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <button class="btn btn-sm btn-outline-danger" name="remove" value="<?= $index ?>">Buang</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <th colspan="4">Jumlah</th>
            <th class="text-end">RM <?= number_format($cart->total(), 2) ?></th>
            <th></th>
        </tr>
        </tfoot>
    </table>

    <form method="post">
        <input type="hidden" name="token" value="<?= Security::escape(Security::csrfToken()) ?>">
        <button class="btn btn-success" name="checkout" value="1">Sahkan tempahan</button>
        <?php if (!Auth::check()): ?>
            <span class="text-muted ms-2">Anda perlu log masuk untuk mengesahkan.</span>
        <?php endif; ?>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../views/footer.php'; ?>
