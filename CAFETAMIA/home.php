<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Cafe Tamia</title>

<style>
#bg-video {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  object-fit: cover;
  z-index: -2;
}

body::before {
  content: "";
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.4);
  z-index: -1;
}

body {
  margin: 0;
  font-family: Arial, sans-serif;
  color: white;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  position: relative;
  z-index: 10;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 20px;
}

.nav-links li a {
  text-decoration: none;
  color: white;
  font-weight: bold;
}

/* 🍔 hamburger */
.hamburger {
  display: none;
  flex-direction: column;
  cursor: pointer;
  z-index: 20;
}

.hamburger .bar {
  height: 3px;
  width: 25px;
  background-color: white;
  margin: 4px 0;
  transition: all 0.3s ease;
  border-radius: 3px;
}

/* ✖ X animation */
.hamburger.active .bar:nth-child(1) {
  transform: translateY(11px) rotate(45deg);
}

.hamburger.active .bar:nth-child(2) {
  opacity: 0;
}

.hamburger.active .bar:nth-child(3) {
  transform: translateY(-11px) rotate(-45deg);
}

@media (max-width: 768px) {
  .hamburger {
    display: flex;
  }

  .nav-links {
    position: absolute;
    top: 60px;
    left: 20px; /* ← dito lang binago, right: 20px → left: 20px */
    flex-direction: column;
    display: none;
    background: rgba(0,0,0,0.85);
    padding: 15px;
    border-radius: 8px;
    width: 200px;
  }

  .nav-links.active {
    display: flex;
  }
}

.hero-text {
  text-align: center;
  margin-top: 120px;
  z-index: 5;
  position: relative;
}

.tagline {
  font-style: italic;
}

.user-box {
  position: absolute;
  top: 10px;
  right: 20px;
  z-index: 20;
}

.logout-btn {
  color: yellow;
  text-decoration: none;
}
</style>
</head>

<body>

<video autoplay muted loop id="bg-video">
  <source src="bgvideo.mp4" type="video/mp4">
</video>

<div class="user-box">
  <?php echo $_SESSION['user_name']; ?> |
  <a href="login.php" class="logout-btn">Logout</a>
</div>

<header>
  <nav class="navbar">

    <div class="hamburger" id="hamburger">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
    </div>

    <ul class="nav-links" id="nav-links">
      <li><a href="home.php">Home</a></li>
      <li><a href="Interiors.html">Interiors</a></li>
      <li><a href="FAQ.html">FAQ</a></li>
      <li><a href="Location.html">Location</a></li>
      <li><a href="Orders.php">Get Your Order</a></li>
      <li><a href="Delivery.html">Delivery</a></li>
      <li><a href="HowToPay.html">Payment</a></li>
      <li><a href="ContactUs.html">Contact Us</a></li>
    </ul>

  </nav>
</header>

<div class="hero-text">
  <h1>Welcome to Cafe Tamia</h1>
  <p class="tagline">Relax, Sip, and Enjoy ☕</p>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const hamburger = document.getElementById("hamburger");
  const navLinks = document.getElementById("nav-links");

  hamburger.addEventListener("click", function() {
    hamburger.classList.toggle("active"); // ← animates icon
    navLinks.classList.toggle("active");
  });

  navLinks.querySelectorAll("a").forEach(function(link) {
    link.addEventListener("click", function() {
      hamburger.classList.remove("active"); // ← resets icon
      navLinks.classList.remove("active");
    });
  });

  document.addEventListener("click", function(e) {
    if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
      hamburger.classList.remove("active"); // ← resets icon
      navLinks.classList.remove("active");
    }
  });
});
</script>

</body>
</html>