<?php
require 'config.php';
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $pid = (int)$_POST['product_id'];
    $qty = max(1,(int)$_POST['qty']);

    // fetch product
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if(!$p){
        $_SESSION['flash'] = 'Product not found.';
        header('Location: shop.php'); exit;
    }

    // store in session cart: array of product_id => ['name','price','qty']
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if(isset($_SESSION['cart'][$pid])){
        $_SESSION['cart'][$pid]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$pid] = [ 'name'=>$p['name'],'price'=>$p['price'],'qty'=>$qty ];
    }
    $_SESSION['flash'] = $p['name'] . ' added to cart.';
    header('Location: shop.php'); exit;
}

header('Location: shop.php');
