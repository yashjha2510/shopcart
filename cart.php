<?php
require 'config.php';
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'templates/header.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
foreach($cart as $item) $total += $item['price'] * $item['qty'];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])){
    if($_POST['confirm'] == '1'){
        // create order
        $stmt = $pdo->prepare('INSERT INTO orders (user_id,total) VALUES (?,?)');
        $stmt->execute([$_SESSION['user']['id'],$total]);
        $orderId = $pdo->lastInsertId();
        $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
        foreach($cart as $pid => $it){
            $stmtItem->execute([$orderId,$pid,$it['qty'],$it['price']]);
        }
        $_SESSION['cart'] = [];
        $msg = 'Thank you for your Order! Your items are on the way.';
    } else {
        $_SESSION['cart'] = [];
        $msg = 'Order Cancelled.';
    }
}
?>
<h2>Your Cart</h2>
<?php if(isset($msg)) echo "<p class='success'>".htmlspecialchars($msg)."</p>"; ?>
<?php if(empty($cart)): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
  <table>
    <thead><tr><th>Product</th><th>Unit Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach($cart as $it): ?>
      <tr>
        <td><?php echo htmlspecialchars($it['name']); ?></td>
        <td><?php echo $it['price']; ?></td>
        <td><?php echo $it['qty']; ?></td>
        <td><?php echo $it['price'] * $it['qty']; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p>Total: <?php echo $total; ?></p>
  <form method="post">
    <label>Do you wish to order? (y=1 / n=0)
      <select name="confirm">
        <option value="1">Yes</option>
        <option value="0">No</option>
      </select>
    </label>
    <button type="submit">Submit</button>
  </form>
<?php endif; ?>
<?php echo "</main></body></html>"; ?>
