<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['fullname']) || !isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// Example data (you can fetch from DB)
$outstanding_balance = 00.00;
$announcements = 3;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      background-color: #f8f9fa;
      display: flex;
      flex-direction: column;   /* stack main + footer */
      min-height: 100vh;
    }

    .main-container {
      flex: 1;
      display: flex;            /* sidebar + main content side by side */
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #1E293B;
      padding-top: 20px;
    }

    .sidebar h2 {
      text-align: center;
      color: green;
      font-size: 18px;
      margin-bottom: 20px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .sidebar ul li a {
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      color: #fff;
      font-weight: bold;
    }

    .sidebar ul li a:hover {
      background: #E2E8F0;
      color: #ffcc00;
    }

    /* Main Content */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      background:#2F4F4F;
      padding: 15px 20px;
      border-bottom: 1px solid #ddd;
    }

    .topbar h1 {
      font-size: 30px;
      margin: 0;
      color: white;
    }

    .content {
      flex: 1;
      padding: 20px;
    }

    .card-container {
      display: flex;
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      flex: 1;
      background:#FFFFFF;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0px 2px 4px rgba(0,0,0,0.1);
    }

    .card h2 {
      font-size: 16px;
      color: ;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 20px;
      font-weight: bold;
      color: blue;
    }

    /* Footer full width */
    .footer {
      width: 100%;
      text-align: center;
      padding: 20px;
      background: #000;
      color: #fff;
    }

    .footer a {
      color: #1E293B;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Quick Navigation</h2>
      <ul>
        <li><a href="Exam card">Exam Card</a></li>
        <li><a href="Dashboard">Dashboard</a></li>
        <li><a href="Results">Results</a></li>
        <li><a href="Student Reporting">Student Reporting</a></li>
        <li><a href="Hostel">Hostel Booking</a></li>
        <li><a href="Unit Registration">Unit Registration</a></li>
        <li><a href="logout.php" style="color:red;">Logout</a></li>
      </ul>
    </div>

    <!-- Main content -->
    <div class="main">
      <div class="topbar">
        <h1>Welcome; <u><b><?php echo htmlspecialchars($_SESSION['fullname']); ?></b></u></h1>
      </div>

      <div class="content">
        <div class="card-container">
          <div class="card">
            <h2>Outstanding Balance</h2>
            <p>Ksh<?php echo number_format($outstanding_balance, 2); ?></p>
          </div>
          <div class="card">
            <h2>Announcements</h2>
            <p><?php echo $announcements; ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer always full width -->
  <div class="footer">
    Email: <a href="mailto:<?php echo htmlspecialchars($_SESSION['email']); ?>">
      <?php echo htmlspecialchars($_SESSION['email']); ?>
    </a><br>
    Powered by AdenoDB © <?php echo date("Y"); ?>
  </div>

</body>
</html>
