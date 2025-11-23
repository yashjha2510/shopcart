<?php
require 'config.php';
include 'templates/header.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND password = ?');
    $stmt->execute([$email,$password]);
    $user = $stmt->fetch();
    if($user){
        $_SESSION['user'] = [ 'id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'] ];
        // initialize empty cart
        if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        header('Location: shop.php'); exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>
<form method="post">
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button type="submit">Login</button>
</form>
<?php echo "</main></body></html>"; ?>
