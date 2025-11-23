<?php
require 'config.php';
include 'templates/header.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    $mobile = trim($_POST['mobile']);
    $age = (int)$_POST['age'];

    if($password !== $confirm){
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if($stmt->fetch()){
            $error = 'Email already registered.';
        } else {
            // NOTE: in production use password_hash. For simplicity we store plain text like the Java code.
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password,mobile,age) VALUES (?,?,?,?,?)');
            $stmt->execute([$name,$email,$password,$mobile,$age]);
            $success = 'Account created. You can now login.';
        }
    }
}
?>
<h2>Sign Up</h2>
<?php if(isset($error)) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>".htmlspecialchars($success)."</p>"; ?>
<form method="post">
  <label>Name <input name="name" required></label>
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <label>Confirm <input type="password" name="confirm" required></label>
  <label>Mobile <input name="mobile"></label>
  <label>Age <input type="number" name="age"></label>
  <button type="submit">Sign Up</button>
</form>
<?php echo "</main></body></html>"; ?>
