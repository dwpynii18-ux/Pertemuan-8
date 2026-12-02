<?php
session_start();

$products = [
    1 => ['name' => 'Mechanical Keyboard', 'price' => 450000],
    2 => ['name' => 'Wireless Mouse', 'price' => 175000],
    3 => ['name' => 'Mousepad XL', 'price' => 85000],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));

        if (isset($products[$productId])) {
            $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
        }
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }

    header('Location: cart.php');
    exit;
}

$totalPrice = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
</head>
<body>
    <h2>Daftar Produk</h2>
    <ul>
        <?php foreach ($products as $id => $item): ?>
            <li>
                <?= htmlspecialchars($item['name']) ?> - Rp<?= number_format($item['price'], 0, ',', '.') ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <input type="number" name="qty" value="1" min="1" style="width:50px;">
                    <button type="submit">Tambah</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <hr>

    <h2>Isi Keranjang</h2>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $id => $qty): ?>
                    <?php
                    if (!isset($products[$id])) continue;
                    $subtotal = $products[$id]['price'] * $qty;
                    $totalPrice += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($products[$id]['name']) ?></td>
                        <td>Rp<?= number_format($products[$id]['price'], 0, ',', '.') ?></td>
                        <td><?= (int) $qty ?></td>
                        <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Total Harga: Rp<?= number_format($totalPrice, 0, ',', '.') ?></strong></p>

        <form method="POST">
            <input type="hidden" name="action" value="clear">
            <button type="submit">Kosongkan Keranjang</button>
        </form>
    <?php endif; ?>
</body>
</html>
