<?php
session_start();
require_once 'products.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!isset($products[$id])) {
    echo "Produk tidak ditemukan. <a href='index.php'>Kembali</a>";
    exit;
}
$p = $products[$id];
?>
<!doctype html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<html>
<head><meta charset="utf-8"><title><?php echo htmlspecialchars($p['name']); ?></title></head>
<body style="font-family:Arial;padding:20px;max-width:800px;margin:auto;">
  <a href="index.php">← Kembali ke Produk</a>
  <h1><?php echo htmlspecialchars($p['name']); ?></h1>
  <img src="<?php echo $p['image']; ?>" style="width:100%;max-width:500px;height:auto;border-radius:8px">
  <p style="font-weight:700">Rp <?php echo number_format($p['price'],0,',','.'); ?></p>
  <p><?php echo htmlspecialchars($p['description']); ?></p>

  <div style="display:flex;gap:8px;align-items:center;">
    <input id="qty" type="number" min="1" value="1" style="width:80px;padding:6px">
    <button id="addBtn" style="padding:8px 12px;background:#28a745;color:#fff;border:0;border-radius:6px;cursor:pointer;">Tambah ke Keranjang</button>
    <a href="cart.php" style="padding:8px 12px;background:#007bff;color:#fff;border-radius:6px;text-decoration:none;margin-left:10px;">Lihat Keranjang</a>
  </div>

<script>
document.getElementById('addBtn').addEventListener('click', async () => {
  const qty = document.getElementById('qty').value || 1;
  const id = <?php echo $p['id']; ?>;
  const resp = await fetch('cart_action.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'add', id:id, qty:qty})
  });
  const data = await resp.json();
  alert(data.message || 'Ditambahkan');
});
</script>
</body>
</html>
