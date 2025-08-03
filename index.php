<?php include 'header.php'; ?>
<div class="main-content">
    <div class="hero-content">
        <h1>Welcome to <span>Tech Savvy</span></h1>
        <p>Your hub for turning complexity into simplicity through innovation.</p>
        <p>We build dynamic <strong>web solutions</strong> and powerful <strong>mobile apps</strong> that help businesses thrive in the digital era.</p>
        <?php if (isset($_SESSION['username'])): ?>
            <!-- If user is logged in -->
            <p class="par">Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            <a href="logout.php" class="btn">Sign Out</a>
        <?php else: ?>
            <!-- If user is NOT logged in -->
            <a href="register.php" class="btn">Join Us</a>
            <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
    </div>
</div>

<section class="features">
    <h2>What We Offer</h2>
    <div class="features-grid">

        <div class="feature-card">
            <h3>🌐 Web Development</h3>
            <p>Custom websites and platforms that are responsive, fast, and user-friendly.</p>
        </div>

        <div class="feature-card">
            <h3>📱 Mobile Apps</h3>
            <p>Cross-platform and native apps tailored to your business goals.</p>
        </div>

        <div class="feature-card">
            <h3>📢 Digital Advertising</h3>
            <p>Targeted campaigns to reach your ideal audience online and grow your brand.</p>
        </div>

        <div class="feature-card">
            <h3>🎨 Logo & Branding</h3>
            <p>Creative designs that reflect your identity and make you stand out.</p>
        </div>

    </div>
</section>
<?php include 'footer.php'; ?>
