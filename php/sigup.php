<?php
$servername = "localhost";
$username = "root";   // MAMP default
$password = "root";       // MAMP default (leave empty unless you set one)
$dbname = "Magla";

// Create connection to MySQL server without selecting a database initially
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!$conn->query($sqlCreateDB)) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($dbname);

// Create table if not exists
$sqlCreateTable = "CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    companyName VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($sqlCreateTable)) {
    die("Error creating table: " . $conn->error);
}

// Get form values safely
$companyName = $conn->real_escape_string($_POST["companyName"]);
$user_email = $conn->real_escape_string($_POST["signupEmail"]);
$phone = $conn->real_escape_string($_POST["phoneNumber"]);
$user_password = password_hash($_POST["signupPassword"], PASSWORD_DEFAULT); // hash password

// check if the email already exists
$sqlCheckUser = "SELECT * FROM users WHERE email = '$user_email'";
$result = $conn->query($sqlCheckUser);
if ($result->num_rows > 0) {
    echo "<p>Email already exists</p>";
    echo "<a href='../create_account.html'>Go back to the registration page</a>";
    exit();
}

// Insert user data
$sqlInsertUser = "INSERT INTO users (companyName, email, phone, password) 
                  VALUES ('$companyName', '$user_email', '$phone', '$user_password')";

if ($conn->query($sqlInsertUser) === TRUE) {
    echo "<script>
        alert('You have successfully registered!');
        
            window.location.href = '../Login.html';
        
    </script>";
} else {
    echo "Error: " . $sqlInsertUser . "<br>" . $conn->error;
}

$conn->close();
?>
