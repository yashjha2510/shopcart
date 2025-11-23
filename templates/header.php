<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ShopCart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
  <div class="container">
    <h1>ShopCart</h1>
    <nav>
      <?php if(isset($_SESSION['user'])): ?>
        <a href="shop.php">Shop</a>
        <a href="cart.php">Cart (<?php echo isset($_SESSION['cart'])? array_sum(array_column($_SESSION['cart'],'qty')):0; ?>)</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="index.php">Home</a>
        <a href="signup.php">Sign Up</a>
        <a href="business_signup.php">Business Sign Up</a>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
