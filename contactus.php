<?php
include 'header.php';

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "techsavvy_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color: red;'>Invalid email format.</p>";
    } else {
        $sql = "INSERT INTO contact_messages (fullname, email, message) VALUES ('$fullname', '$email', '$message')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>Message sent successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

<div class="main-content">
    <h1><span>Contact</span> Us</h1>

    <form class="form" method="post" action="contactus.php">
        <input type="text" name="fullname" placeholder="Your Full Name" required>
        <input type="email" name="email" placeholder="Your Email Address" required>
        <textarea name="message" placeholder="Type your message here..." rows="5" required></textarea>
        <button class="btnn" type="submit">Send Message</button>
    </form>

    <hr>

    <p>You can also reach out to me directly:</p>
    <ul>
        <strong>Name:</strong> Solomon Nyabola.<br>
        <strong>Phone:</strong> <a href="tel:+254757558387">+254 757 558 387</a><br>
        <strong>Email:</strong> <a href="mailto:natabonasolonon@gmail.com">natabonasolonon@gmail.com</a>
    </ul>
</div>

<?php
$conn->close();
include 'footer.php';
?>
