<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Registered successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Cafe Tamia</title>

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
  background: url('TAMIA.jpg') no-repeat center center/cover;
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

/* MESSAGE */
.message {
  text-align: center;
  margin-bottom: 10px;
  font-size: 14px;
}

/* LINK */
a {
  color: #ffcc70;
  text-decoration: none;
}

/* CENTER TEXT */
.login-text {
  margin-top: 10px;
  text-align: center;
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

      <h2>Create Account</h2>

      <?php if($message): ?>
        <p class="message"><?php echo $message; ?></p>
      <?php endif; ?>

      <form method="POST">

        <div class="input-group">
          <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Register</button>

      </form>
<br>
      <p class="login-text">
        Already have account? <a href="login.php">Login</a>
      </p>

    </div>
  </div>

</div>

</body>
</html>