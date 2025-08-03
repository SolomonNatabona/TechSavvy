<?php
// Database config — adjust according to your setup
$servername = "localhost";
$username = "root"; // default XAMPP username
$password = "";     // default XAMPP password is empty
$dbname = "techsavvy_db"; // create this DB beforehand

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize form inputs
$fullname = $conn->real_escape_string($_POST['fullname']);
$user = $conn->real_escape_string($_POST['username']);
$email = $conn->real_escape_string($_POST['email']);
$pass = $_POST['password'];

// Basic validation
if (empty($fullname) || empty($user) || empty($email) || empty($pass)) {
    die("Please fill all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// Hash the password for security
$hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

// Check if username or email already exists
$sql_check = "SELECT * FROM users WHERE username='$user' OR email='$email'";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    die("Username or Email already exists.");
}

// Insert new user
$sql = "INSERT INTO users (fullname, username, email, password) VALUES ('$fullname', '$user', '$email', '$hashedPassword')";

if ($conn->query($sql) === TRUE) {
    // Redirect to homepage after successful registration
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
