<?php
// cart_action.php - menangani aksi add/update/remove pada cart (AJAX)
session_start();
header('Content-Type: application/json');

require_once 'products.php';

// inisialisasi cart di session sebagai [product_id => qty]
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// ambil input (JSON body atau form)
$input = $_POST;
if (empty($input)) {
    // juga support JSON payload
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (is_array($json)) $input = $json;
}

$action = isset($input['action']) ? $input['action'] : '';

$response = ['success' => false];

switch ($action) {
    case 'add':
        $id = (int)($input['id'] ?? 0);
        $qty = max(1, (int)($input['qty'] ?? 1));
        if (isset($products[$id])) {
            if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty;
            else $_SESSION['cart'][$id] = $qty;
            $response['success'] = true;
            $response['message'] = 'Produk ditambahkan ke keranjang.';
        } else {
            $response['message'] = 'Produk tidak ditemukan.';
        }
        break;
    case 'update':
        $id = (int)($input['id'] ?? 0);
        $qty = (int)($input['qty'] ?? 0);
        if (isset($_SESSION['cart'][$id])) {
            if ($qty > 0) $_SESSION['cart'][$id] = $qty;
            else unset($_SESSION['cart'][$id]);
            $response['success'] = true;
            $response['message'] = 'Keranjang diperbarui.';
        } else {
            $response['message'] = 'Item tidak ada di keranjang.';
        }
        break;
    case 'remove':
        $id = (int)($input['id'] ?? 0);
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $response['success'] = true;
            $response['message'] = 'Item dihapus.';
        } else {
            $response['message'] = 'Item tidak ada di keranjang.';
        }
        break;
    case 'count':
        $count = 0;
        foreach ($_SESSION['cart'] as $q) $count += $q;
        $response['success'] = true;
        $response['count'] = $count;
        break;
    case 'items':
        // kembalikan detail item + total
        $items = [];
        $total = 0;
        foreach ($_SESSION['cart'] as $pid => $qty) {
            if (isset($products[$pid])) {
                $p = $products[$pid];
                $subtotal = $p['price'] * $qty;
                $items[] = [
                    'id' => $pid,
                    'name' => $p['name'],
                    'price' => $p['price'],
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                    'image' => $p['image']
                ];
                $total += $subtotal;
            }
        }
        $response['success'] = true;
        $response['items'] = $items;
        $response['total'] = $total;
        break;
    default:
        $response['message'] = 'Aksi tidak diketahui.';
}

echo json_encode($response);
