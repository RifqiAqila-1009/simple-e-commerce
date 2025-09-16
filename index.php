<?php
// index.php - product listing + search (client-side search)
session_start();
require_once 'products.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Store - Produk</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body{font-family: Arial, sans-serif; padding:20px; max-width:1000px; margin:auto;}
    header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
    .search {flex:1;margin:0 20px;}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;}
    .card{border:1px solid #ddd;padding:12px;border-radius:8px;}
    .card img{width:100%;height:140px;object-fit:cover;border-radius:6px;}
    .price{font-weight:700;margin-top:8px;}
    .btn{display:inline-block;padding:8px 12px;border-radius:6px;border:0;background:#007bff;color:white;cursor:pointer;text-decoration:none;}
    .btn.secondary{background:#6c757d;}
    nav a{margin-left:12px;}
    #cart-count{background:#dc3545;color:#fff;padding:3px 7px;border-radius:12px;font-size:12px;vertical-align:super;}
  </style>
</head>
<body>
<header>
  <div><strong>SimpleStore</strong></div>
  <div class="search">
    <input id="searchInput" placeholder="Cari produk..." style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc">
  </div>
  <nav>
    <a href="cart.php" class="btn secondary">Keranjang (<span id="cart-count">0</span>)</a>
  </nav>
</header>

<div id="productGrid" class="grid">
  <?php foreach ($products as $p): ?>
    <div class="card" data-name="<?php echo htmlspecialchars(strtolower($p['name'])); ?>">
      <img src="<?php echo $p['image']; ?>" alt="">
      <h4><?php echo htmlspecialchars($p['name']); ?></h4>
      <div class="price">Rp <?php echo number_format($p['price'],0,',','.'); ?></div>
      <p style="font-size:13px;"><?php echo htmlspecialchars($p['description']); ?></p>
      <div style="display:flex;gap:8px;">
        <a class="btn" href="product.php?id=<?php echo $p['id']; ?>">Lihat Detail</a>
        <button class="btn add-to-cart" data-id="<?php echo $p['id']; ?>">Tambah ke Keranjang</button>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script>
// client-side search filter
const searchInput = document.getElementById('searchInput');
const productGrid = document.getElementById('productGrid');
searchInput.addEventListener('input', () => {
  const q = searchInput.value.trim().toLowerCase();
  Array.from(productGrid.children).forEach(card => {
    const name = card.getAttribute('data-name') || '';
    card.style.display = name.includes(q) ? '' : 'none';
  });
});

// add to cart via AJAX
async function addToCart(id, qty=1) {
  const resp = await fetch('cart_action.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'add', id:id, qty:qty})
  });
  const data = await resp.json();
  alert(data.message || 'Done');
  updateCartCount();
}

document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', e => addToCart(e.currentTarget.dataset.id));
});

async function updateCartCount(){
  const resp = await fetch('cart_action.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'count'})
  });
  const data = await resp.json();
  document.getElementById('cart-count').textContent = (data.count ?? 0);
}

// init
updateCartCount();
</script>
</body>
</html>
