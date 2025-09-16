<?php
session_start();
require_once 'products.php';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang Belanja</title>
<link rel="stylesheet" href="style.css">
<style>
body{font-family:Arial;padding:20px;max-width:900px;margin:auto;}
.table{width:100%;border-collapse:collapse;}
.table th,.table td{border-bottom:1px solid #eee;padding:10px;text-align:left;}
.qty{width:70px;}
.btn{padding:6px 10px;border-radius:6px;border:0;cursor:pointer;}
.btn.primary{background:#007bff;color:#fff;}
.btn.danger{background:#dc3545;color:#fff;}
.summary{border:1px solid #ddd;padding:12px;border-radius:8px;}
</style>
</head>
<body>
  <a href="index.php">← Lanjut Belanja</a>
  <h2>Keranjang</h2>

  <div id="cartContainer">Memuat keranjang...</div>

<script>
async function fetchCart() {
  const resp = await fetch('cart_action.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'items'})
  });
  const data = await resp.json();
  const container = document.getElementById('cartContainer');
  if (!data.success) {
    container.innerHTML = '<p>Gagal memuat keranjang.</p>';
    return;
  }
  if (data.items.length === 0) {
    container.innerHTML = '<p>Keranjang kosong. <a href="index.php">Belanja sekarang</a></p>';
    return;
  }

  let html = '<table class="table"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>';
  data.items.forEach(it => {
    html += `<tr>
      <td>
        <img src="${it.image}" style="width:80px;height:60px;object-fit:cover;border-radius:6px;margin-right:8px;vertical-align:middle">
        ${it.name}
      </td>
      <td>Rp ${numberWithDots(it.price)}</td>
      <td><input class="qty" type="number" min="1" value="${it.qty}" data-id="${it.id}"></td>
      <td>Rp ${numberWithDots(it.subtotal)}</td>
      <td><button class="btn danger remove" data-id="${it.id}">Hapus</button></td>
    </tr>`;
  });
  html += `</tbody></table>
    <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;">
      <div class="summary"><strong>Total: Rp ${numberWithDots(data.total)}</strong></div>
      <div>
        <a class="btn primary" href="checkout.php">Lanjut ke Checkout</a>
      </div>
    </div>`;
  container.innerHTML = html;

  // bind events
  document.querySelectorAll('.qty').forEach(input => {
    input.addEventListener('change', async (e) => {
      const id = e.target.dataset.id;
      let qty = parseInt(e.target.value) || 1;
      if (qty < 1) qty = 1;
      await updateCart(id, qty);
      fetchCart();
    });
  });
  document.querySelectorAll('.remove').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      if (!confirm('Hapus item?')) return;
      await removeItem(e.currentTarget.dataset.id);
      fetchCart();
    });
  });
}

function numberWithDots(x){
  return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

async function updateCart(id, qty){
  await fetch('cart_action.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'update', id:id, qty:qty})
  });
}

async function removeItem(id){
  await fetch('cart_action.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'remove', id:id})
  });
}

fetchCart();
</script>
</body>
</html>
