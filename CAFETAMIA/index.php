<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cafe Tamia</title>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
    }

    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      z-index: -1;
    }

    body::before {
      content: "";
      position: fixed;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
    }

    .center-box {
      position: relative;
      z-index: 1;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      gap: 20px;
      text-align: center;
    }

    .btn-group {
      display: flex;
      gap: 20px;
    }

    button {
      padding: 12px 30px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      background: #ffcc70;
      font-weight: bold;
    }

    button:hover {
      background: #ffaa33;
    }

    .divider {
      display: flex;
      align-items: center;
      width: 250px;
      margin: 10px 0;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: white;
    }

    .divider span {
      margin: 0 10px;
      font-size: 14px;
    }

    .google-btn {
      background: white;
      color: black;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .google-btn img {
      width: 20px;
    }
  </style>
</head>

<body>

<video autoplay muted loop id="bg-video">
  <source src="bgvideo.mp4" type="video/mp4">
</video>

<div class="center-box">
  <h1>Welcome to Cafe Tamia!</h1>

  <b>

  <div class="btn-group">
    <button onclick="goLogin()">Sign In</button>
    <button onclick="goSignup()">Sign Up</button>
  </div>

  <div class="divider">
    <span>OR</span>
  </div>

  <button class="google-btn" onclick="googleLogin()">
    <img src="https://developers.google.com/identity/images/g-logo.png">
    Sign in with Google
  </button>
</div>

<script>
  function goLogin() {
    window.location.href = "login.php";
  }

  function goSignup() {
    window.location.href = "register.php";
  }


function googleLogin() {
  window.location.href = "oauth_google.php";
}
</script>

</body>
</html>