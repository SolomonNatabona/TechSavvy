<?php include 'header.php'; ?>
<div class="main-content">
    <h1><span>Register</span> Now</h1>
    <form class="form" action="registerprocess.php" method="post">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btnn" type="submit">Register</button>
    </form>
</div>
<?php include 'footer.php'; ?>
