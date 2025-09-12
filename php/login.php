<?php
// Start session
session_start();

$servername = "localhost";
$username = "root";
$password = "root";   // adjust if needed
$dbname = "Magla";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get posted values
$user_email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$user_password = isset($_POST["user_password"]) ? $_POST["user_password"] : "";

// Debug: show what was received
if (empty($user_email) || empty($user_password)) {
    die("DEBUG: Missing email or password from form. Email: '$user_email'");
}

// Prepare and bind
$stmt = $conn->prepare("SELECT id, companyName, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($user_password, $row["password"])) {
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["companyName"] = $row["companyName"];
        $_SESSION["email"] = $row["email"];
        $_SESSION["isloggedin"] = true;

        // Check if user is admin based on email domain
        if (strpos($row["email"], '@magla.org') !== false) {
            // Redirect to admin dashboard
            echo "<script>
                alert('Login successful! Welcome Admin.');
                window.location.href = '../Admin.html';
            </script>";
        } else {
            // Redirect to customer home page
            echo "<script>
                alert('Login successful! Welcome.');
                window.location.href = '../C_Home.html';
            </script>";
        }
        exit();
    } else {
        die("DEBUG: Password mismatch. Entered: '$user_password' Stored hash: '{$row["password"]}'");
    }
} else {
    die("DEBUG: No user found for email '$user_email'. Check database table.");
}

$stmt->close();
$conn->close();
?>