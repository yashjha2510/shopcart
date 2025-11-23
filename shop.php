<?php
require 'config.php';
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'templates/header.php';

$products = $pdo->query('SELECT * FROM products')->fetchAll();
?>
<h2>Products</h2>
<table class="products">
<thead><tr><th>Product</th><th>Price</th><th>Qty</th><th></th></tr></thead>
<tbody>
<?php foreach($products as $p): ?>
<tr>
  <td><?php echo htmlspecialchars($p['name']); ?></td>
  <td><?php echo $p['price']; ?></td>
  <form method="post" action="add_to_cart.php">
    <td><input type="number" name="qty" value="1" min="1"></td>
    <td>
      <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
      <button type="submit">Add to cart</button>
    </td>
  </form>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php echo "</main></body></html>"; ?>
