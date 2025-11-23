<?php
require 'config.php';
include 'templates/header.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $bname = trim($_POST['bname']);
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
            $stmt = $pdo->prepare('INSERT INTO users (name,business_name,email,password,mobile,age,is_business) VALUES (?,?,?,?,?,?,1)');
            $stmt->execute([$name,$bname,$email,$password,$mobile,$age]);
            $success = 'Business account created. You can now login.';
        }
    }
}
?>
<h2>Business Sign Up</h2>
<?php if(isset($error)) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>".htmlspecialchars($success)."</p>"; ?>
<form method="post">
  <label>Your Name <input name="name" required></label>
  <label>Business Name <input name="bname"></label>
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <label>Confirm <input type="password" name="confirm" required></label>
  <label>Mobile <input name="mobile"></label>
  <label>Age <input type="number" name="age"></label>
  <button type="submit">Sign Up</button>
</form>
<?php echo "</main></body></html>"; ?>
