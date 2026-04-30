<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: home.php");
            exit();

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Cafe Tamia</title>

<style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
}

/* 🔲 SPLIT SCREEN */
.container {
  display: flex;
  height: 100vh;
}

/* 🖼️ LEFT SIDE (IMAGE) */
.left {
  flex: 1;
  background: url('CAFE.jpg') no-repeat center center/cover;
}

/* 📦 RIGHT SIDE (FORM) */
.right {
  flex: 1;
  background: #111;
  display: flex;
  justify-content: center;
  align-items: center;
  color: white;
}

/* FORM BOX */
.form-box {
  width: 320px;
}

h2 {
  margin-bottom: 20px;
}

/* INPUT GROUP */
.input-group {
  width: 100%;
  margin-bottom: 15px;
}

.input-group input {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: none;
  outline: none;
  font-size: 14px;
  box-sizing: border-box;
}

/* FOCUS EFFECT */
.input-group input:focus {
  box-shadow: 0 0 6px #ffcc70;
}

/* BUTTON */
button {
  width: 100%;
  padding: 12px;
  background: #ffcc70;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
}

button:hover {
  background: #ffaa33;
}

/* ERROR */
.error {
  color: #ff8080;
  font-size: 14px;
  margin-bottom: 10px;
}

/* LINK */
a {
  color: #ffcc70;
  text-decoration: none;
}

/* 📱 RESPONSIVE */
@media (max-width: 768px) {
  .left {
    display: none;
  }
  .right {
    flex: 1;
  }
}
</style>
</head>

<body>

<div class="container">

  <!-- 🖼️ LEFT IMAGE -->
  <div class="left"></div>

  <!-- 📦 RIGHT FORM -->
  <div class="right">
    <div class="form-box">

      <h2>Sign In</h2>

      <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
      <?php endif; ?>

      <form method="POST">

        <div class="input-group">
          <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Login</button>

      </form>
<br>
      <p style="margin-top:10px; text-align:center;">
  No account? <a href="register.php">Sign Up</a>
</p>

    </div>
  </div>

</div>

</body>
</html>