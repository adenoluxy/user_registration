<?php
$server_host = "localhost";
$server_username = "root";
$server_password = "";
$database_name = "registration";

$conn = mysqli_connect($server_host, $server_username, $server_password, $database_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fullname']; 
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dob = $_POST['dob'];

    $sql = "INSERT INTO login_reg (`fullname`, `email`, `dateofbirth`, `password`)
            VALUES ('$name', '$email', '$dob', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful. <a href='login.html'>Login Now</a>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Form not submitted. <a href='register.html'>Go Back</a>";
}

$conn->close();
?>
