<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tech Savvy</title>
    <link rel="stylesheet" href="style.css"> <!-- Link your CSS -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/techsavvy.jpg">
</head>
<body>
<nav class="navbar">
    <div class="logo">Tech Savvy</div>
    
    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle menu">
        &#9776; <!-- Hamburger Icon -->
    </button>

    <ul class="nav-links" id="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contactus.php">Contact Us</a></li>

        <?php if (isset($_SESSION['username'])): ?>
            <li><a href="logout.php">Sign Out</a></li>
        <?php else: ?>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
<script>
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');
    const navLinkItems = document.querySelectorAll('#nav-links a');

    // Toggle the nav menu when the hamburger icon is clicked
    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    // Close the nav menu when a link is clicked
    navLinkItems.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });
</script>

</body>
</html>

