<?php
session_start();
require_once 'products.php';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Checkout</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<style>
body{font-family:Arial;padding:20px;max-width:900px;margin:auto;}
.form-row{margin-bottom:10px;}
label{display:block;margin-bottom:4px;}
input,textarea,select{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;}
.btn{padding:10px 14px;border:0;border-radius:6px;background:#28a745;color:#fff;cursor:pointer;}
.summary{border:1px solid #ddd;padding:12px;border-radius:8px;margin-top:12px;}
</style>
</head>
<body>
  <a href="cart.php">← Kembali ke Keranjang</a>
  <h2>Checkout</h2>

  <div id="orderSummary">Memuat ringkasan...</div>

  <h3>Data Pemesan</h3>
  <form id="checkoutForm">
    <div class="form-row">
      <label>Nama Lengkap</label>
      <input name="name" required>
    </div>
    <div class="form-row">
      <label>Email</label>
      <input name="email" type="email" required>
    </div>
    <div class="form-row">
      <label>Telepon</label>
      <input name="phone" required>
    </div>
    <div class="form-row">
      <label>Alamat Pengiriman</label>
      <textarea name="address" rows="3" required></textarea>
    </div>
    <div class="form-row">
      <label>Metode Pembayaran</label>
      <select name="payment">
        <option value="bank">Transfer Bank</option>
        <option value="cod">Cash on Delivery</option>
        <option value="ewallet">E-wallet</option>
      </select>
    </div>

    <button class="btn" type="submit">Buat Pesanan</button>
  </form>

<script>
async function loadSummary(){
  const resp = await fetch('cart_action.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'items'})
  });
  const data = await resp.json();
  const el = document.getElementById('orderSummary');
  if (!data.success || data.items.length === 0) {
    el.innerHTML = '<p>Keranjang kosong. <a href="index.php">Belanja dulu</a></p>';
    document.getElementById('checkoutForm').style.display = 'none';
    return;
  }
  let html = '<div class="summary"><strong>Ringkasan Pesanan:</strong><ul>';
  data.items.forEach(it => {
    html += `<li>${it.name} x ${it.qty} — Rp ${numberWithDots(it.subtotal)}</li>`;
  });
  html += `</ul><div><strong>Total: Rp ${numberWithDots(data.total)}</strong></div></div>`;
  el.innerHTML = html;
}

function numberWithDots(x){ return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."); }

document.getElementById('checkoutForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const data = new FormData(form);
  // send to submit_order.php (POST)
  const resp = await fetch('submit_order.php', {
    method:'POST',
    body: data
  });
  const text = await resp.text();
  // show response (could be HTML)
  document.body.innerHTML = text;
});

loadSummary();
</script>
</body>
</html>
