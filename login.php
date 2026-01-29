<?php
session_start();

$server_host = "localhost";
$server_username = "root";
$server_password = "";
$database_name = "registration";

// Connect to database
$conn = mysqli_connect($server_host, $server_username, $server_password, $database_name);

// Check connection
if (!$conn) {
    die("<div style='background: #ffdddd; color: #a94442; padding: 15px; margin: 10px auto; border: 1px solid #a94442; width: 50%; text-align: center;'>Connection failed: " . mysqli_connect_error() . "</div>");
}


// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM login_reg WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Verify the hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];
            header("Location: welcome_site.php");
            exit();
        } else {
            // Incorrect password
            echo "<div style='background: #ffdddd; color: #a94442; padding: 15px; margin: 10px auto; border: 1px solid #a94442; width: 50%; text-align: center;'>Incorrect password.</div>";
        }
    } else {
        // User not found
        echo "<div style='background: #ffdddd; color: #a94442; padding: 15px; margin: 10px auto; border: 1px solid #a94442; width: 50%; text-align: center;'>User not found.</div>";
    }
} else {
    // Invalid request
    echo "<div style='background: #fff3cd; color: #856404; padding: 15px; margin: 10px auto; border: 1px solid #ffeeba; width: 50%; text-align: center;'>Invalid request.</div>";
}

mysqli_close($conn);
?>
