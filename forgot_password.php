<?php
// Handle password reset logic
$server_host = "localhost";
$server_username = "root";
$server_password = "";
$database_name = "registration";

$conn = mysqli_connect($server_host, $server_username, $server_password, $database_name);
$message = "";

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM login_reg WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $update = mysqli_query($conn, "UPDATE login_reg SET password = '$new_password' WHERE email = '$email'");
        if ($update) {
            $message = "✅ Password updated successfully.";
        } else {
            $message = "❌ Failed to update password.";
        }
    } else {
        $message = "⚠️ No user found with that email.";
    }
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password</title>
  <style>
    body {
      background: #2F4F4F;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: Arial, sans-serif;
    }
    .form-container {
      background:#1E293B;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      width: 300px;
    }
    input, button {
      display: block;
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: none;
    }
    button {
      background: grey;
      color: white;
      cursor: pointer;
      height: 30px;
      width: 320px;
    }
    .message {
      color: white;
      margin-top: 15px;
    }
    a {
      color: blue;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2 style="color: black;">Reset Password</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="new_password" placeholder="New password" required>

    
<div class="message"><?php echo $message; ?></div>
<a href="login.html">
  <button type="button">Login now</button></a>
     <button type="submit">Reset</button>
</form>
</body>
</html>
