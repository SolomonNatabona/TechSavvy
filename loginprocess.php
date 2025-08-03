<?php
// Database config
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "techsavvy_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

$email = $conn->real_escape_string($_POST['email']);
$pass = $_POST['password'];

// Basic validation
if (empty($email) || empty($pass)) {
    die("Please fill in both fields.");
}

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (password_verify($pass, $row['password'])) {
        // Login success
        $_SESSION['username'] = $row['username'];
        header("Location: index.php");
        exit();
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "No user found with that email.";
}

$conn->close();
?>
