<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oni > Crops</title>
  <!-- CSS Init -->
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="./styles/Overlay.css">
  <link rel="stylesheet" href="./styles/sidebarStyle.css">
  <link rel="stylesheet" href="./styles/cropStyle.css">
  <link rel="stylesheet" href="./styles/sectionStyle.css">
  <link rel="stylesheet" href="./styles/yieldStyle.css">
  <!-- BOX icons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Animate CSS lib -->
  <link href="./styles/animate.min.css" rel="stylesheet">

</head>

<body>
  
<?php include "confirm_modals.php"; ?>
<?php include "form_modals_crops.php"; ?>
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
          <li class="menu-link selected">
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
          <li class="menu-link">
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
      MANAGE CROPS
      <div class="user">
        <img id="mainpic-prev" src="" alt="" srcset="">
        <?php include "user.php"; ?>
      </div>
    </div>

    <div class="crops-navigator">
      <ul class="nabs">
        <li class="nav crop1 on">Crops & Lands</li>
        <li class="nav crop2"><span class="harvest_notif"></span> Harvests</li>
      </ul>
    </div>

    <div class="section-content">
      <div class="crops-body">
          <div class="crops-container">
            <div class="crop-lagayan">
              <div class="crop-slider">
                <ul id="crop_slider">
                  <li><button type="button" data-btn="all" class="active">All</button></li>
                </ul>
              </div>
              <div class="cropContainer">
              </div>
            </div>
            <button class="addCrop">
              <i class='bx bx-plus-medical'></i>
              Add a Crop
            </button>
          </div>
    
          <div class="lands-container">
            <div class="land-lagayan">
              <table class="landsTB">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Area</th>
                    <th>Crops</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
            <button class="addLand">
              <i class='bx bx-plus-medical'></i>
              Add a Land
            </button>
          </div>
        </div>

        <div class="crops-land">
          <div class="backFL0">
            <i class="fa-regular fa-circle-left" id="backFL"></i>
            <button class="addCropLand" id="addCropLand">
              <i class='bx bx-plus-medical'></i>
              Add a Crop
            </button>
          </div>
          <div class="crop-table-card">
            <div class="landName">Silangang Maisan</div>
          </div>
          <table class="CropLandTB">
            <thead>
              <tr>
                <th>Crops</th>
                <th>Class</th>
                <th>Date Planted</th>
                <th>Scheduled Harvest</th>
                <th>Space Occupied (m²)</th>
                <th>Price per KG</th>
                <th>Actions</th>
                <th>Harvest Option</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
            </table>
        </div>

        
      <div class="harvests-body">
        <div class="harvests-container">
          <table class="harvestTB">
            <thead>
              <tr>
                <th>Land Name</th>
                <th>Crop</th>
                <th>Date Harvested</th>
                <th>Total Harvest (kg)</th>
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
  <script defer src="./js/session-check.js"></script>
  <script defer src="./js/script.js"></script>

</body>
</html>