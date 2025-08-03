<?php include 'header.php'; ?>
<div class="main-content">
    <h1><span>Login</span> to Your Account</h1>
    <form class="form" action="loginprocess.php" method="post">
        <input type="name" name="username" placeholder="username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btnn" type="submit">Login</button>
    </form>
</div>
<?php include 'footer.php'; ?>
