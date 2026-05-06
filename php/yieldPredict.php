<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oni > Predict</title>
  <!-- CSS Init -->
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="./styles/sidebarStyle.css">
  <link rel="stylesheet" href="./styles/sectionStyle.css">
  <link rel="stylesheet" href="./styles/Overlay.css">
  <link rel="stylesheet" href="./styles/yieldStyle.css">
  <!-- BOX icons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
  
<?php include "confirm_modals.php"; ?>
<?php include "success-notif.php"; ?>
<div class="formOverlay"></div>

<nav class="sidebar">
    <header>
      <div class="top-sidebar">
        <span class="logo-container">
          <img src="./assets/LOGO.png" class="oni-logo" alt="">
        </span>
        <div class="company-title">
          <strong>Oni</strong><br>
          AgriFarm
        </div>
      </div>
      <i class="bx bx-chevron-left close-icon"></i>
    </header>
  
    <div class="menu">
      <ul class="middle-sidebar">
        <a href="dashboard.php">
          <li class="menu-link">
            <i class="bx bx-stats icon"></i>
            <span class="menu-text">
              Dashboard
            </span>
          </li>
        </a>
        <a href="crops.php">
          <li class="menu-link">
            <i class="bx bx-leaf icon"></i>
            <span class="menu-text">
              Manage Crops
            </span>
          </li>
        </a>
        <a href="tasks.php">
          <li class="menu-link">
            <i class="bx bx-task icon"></i>
            <span class="menu-text">
              Manage Tasks
            </span>
          </li>
        </a>
        <a href="yieldPredict.php">
          <li class="menu-link selected">
          <i class="fa-solid fa-money-check-dollar"></i>
            <span class="menu-text">
              Monetary
            </span>
          </li>
        </a>
      </ul>
    </div>
  
    <div class="end-sidebar">
      <li class="menu-link link-mode">
        <i class="bx bx-sun icon"></i>
        <i class="bx bx-moon icon"></i>
        <span class="menu-text text-mode">
          Light Mode
        </span>
        <div class="mode"></div>
      </li>
      <li class="menu-link" id="logout">
        <i class="bx bx-log-out icon"></i>
        <span class="menu-text">
            Logout
          </span>
      </li>
    </div>
  </nav>

  <div class="section-background"></div>

  <section class="section-container">
    <div class="section-header">
      Manage Sales and Expenses
      <div class="user">
        <img id="mainpic-prev" src="" alt="" srcset="">
        <?php include "user.php"; ?>
      </div>
    </div>

    <div class="mons-navigator">
      <ul class="nabs">
        <li class="nav mon1 on">Sales</li>
        <li class="nav mon2">Expenses</li>
      </ul>
    </div>

    <div class="section-content">
      <div class="sales-body">
        <div class="sales-container">
          <table class="salesTB">
            <thead>
              <tr>
                <th>Land Name</th>
                <th>Crop</th>
                <th>Total Harvest (kg)</th>
                <th>Date Harvested</th>
                <th>Sales Revenue</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
          </div>
        </div>
      <div class="expense-body">
        <div class="expense-container">
          <table class="expenseTB">
            <thead>
              <tr>
                <th>Expense Type</th>
                <th>Total Expenditure</th>
                <th>Date Recorded</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
          </div>
        </div>
      </div>
  </section>
  
  <!-- JS init -->
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="./js/session-check.js"></script>
  <script defer src="mon-functions.js"></script>
  <script defer src="./js/script.js"></script>

</body>
</html>