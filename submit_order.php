<?php
session_start();
require_once 'products.php';

// ambil cart dari session
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<p>Keranjang kosong. <a href='index.php'>Kembali</a></p>";
    exit;
}

// ambil form
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment = trim($_POST['payment'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Nama wajib diisi.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
if ($address === '') $errors[] = 'Alamat wajib diisi.';

if (!empty($errors)) {
    echo "<h3>Terjadi kesalahan:</h3><ul>";
    foreach ($errors as $err) echo "<li>".htmlspecialchars($err)."</li>";
    echo "</ul><p><a href='checkout.php'>Kembali ke checkout</a></p>";
    exit;
}

// hitung total + detail items
$items = [];
$total = 0;
foreach ($cart as $pid => $qty) {
    if (!isset($products[$pid])) continue;
    $p = $products[$pid];
    $subtotal = $p['price'] * $qty;
    $items[] = [
        'id'=>$pid,'name'=>$p['name'],'price'=>$p['price'],'qty'=>$qty,'subtotal'=>$subtotal
    ];
    $total += $subtotal;
}

// Simulasi menyimpan order (di session). Di aplikasi nyata -> simpan ke DB.
$order_id = time() . rand(100,999);
$_SESSION['last_order'] = [
    'order_id'=>$order_id,
    'name'=>$name,
    'email'=>$email,
    'phone'=>$phone,
    'address'=>$address,
    'payment'=>$payment,
    'items'=>$items,
    'total'=>$total,
    'created_at'=>date('Y-m-d H:i:s')
];

// kosongkan cart
unset($_SESSION['cart']);

// tampilkan konfirmasi
?>
<!doctype html>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<html>
<head><meta charset="utf-8"><title>Order Selesai</title></head>
<body style="font-family:Arial;padding:20px;max-width:800px;margin:auto;">
  <h2>Terima kasih, pesanan Anda berhasil!</h2>
  <p>ID Pesanan: <strong><?php echo htmlspecialchars($order_id); ?></strong></p>
  <p>Nama: <?php echo htmlspecialchars($name); ?> — Metode pembayaran: <?php echo htmlspecialchars($payment); ?></p>
  <h3>Rincian:</h3>
  <ul>
    <?php foreach ($items as $it): ?>
      <li><?php echo htmlspecialchars($it['name']); ?> x <?php echo $it['qty']; ?> — Rp <?php echo number_format($it['subtotal'],0,',','.'); ?></li>
    <?php endforeach; ?>
  </ul>
  <p><strong>Total Bayar: Rp <?php echo number_format($total,0,',','.'); ?></strong></p>

  <p>Kami telah mengirimkan konfirmasi ke email: <strong><?php echo htmlspecialchars($email); ?></strong></p>
  <p><a href="index.php">Kembali ke toko</a></p>
</body>
</html>
