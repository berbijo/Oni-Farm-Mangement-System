<?php include "functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oni > Dashboard</title>
  <!-- CSS Init -->
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="./styles/sidebarStyle.css">
  <link rel="stylesheet" href="./styles/sectionStyle.css">
  <link rel="stylesheet" href="./styles/dashboardStyle.css">
  <link rel="stylesheet" href="./styles/Overlay.css">
  <link rel="stylesheet" href="./styles/yieldStyle.css">
  <!-- BOX icons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>

<body>
  
  <?php include "confirm_modals.php"; ?>
<?php include "success-notif.php"; ?>
  <div class="blurOverlay"></div>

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
          <li class="menu-link selected">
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
          <li class="menu-link">
            <i class="fa-solid fa-money-check-dollar"></i>
            <span class="menu-text">
              Monetary
            </span>
          </li>
        </a>
        <a id="predictOpen">
          <li class="menu-link">
          <i class="fa-solid fa-eye-low-vision"></i>
            <span class="menu-text">
              Predict Yield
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

  <section class="dashboard section-container">
    <div class="section-header">
      DASHBOARD
      <div class="user">
         <img id="mainpic-prev" src="" alt="" srcset="">
        <?php include "user.php"; ?>
      </div>
    </div>

    


    <div class="grid-wrapper">
      <div class="graphs-grid">
        <div class="grid-con">
          <span id="sales-indicator">
            Sales
          </span>
          <span>
            <div class="icon">
              <i class="fa-solid fa-sack-dollar"></i>
            </div>
            <div id="sales-val" class="val">
              120,000
            </div>
          </span>
        </div>
        <div class="grid-con">
        <span>
            Profit
          </span>
          <span>
            <div class="icon">
              <i class="fa-solid fa-peso-sign"></i>
            </div>
            <div id="profit-val" class="val">
              365,000
            </div>
          </span>
        </div>
        <div class="grid-con">
        <span>
            Farm Area (ha)
          </span>
          <span>
            <div class="icon">
              <i class="fa-solid fa-layer-group"></i>
            </div>
            <div id="area-val" class="val">
              120
            </div>
          </span>
        </div>
        <div class="grid-con">
        <span>
            Crops
          </span>
          <span>
            <div class="icon">
             <i class='bx bxs-leaf'></i>
            </div>
            <div id="crops-val" class="val">
              7
            </div>
          </span>
        </div>
      </div>
      <div class="inner-grid">
          <div class="grid-con">
            <canvas id="oni-polarChart" width="200px" height="20">ey</canvas>
          </div>
          <div class="grid-con">
            <canvas id="oni-lineChart" width="200px" height="100%">ey</canvas>
          </div>
        </div>
        <div class="third-grid">
          <div class="current-activities">
            <div class="header">
            <i class="fa-brands fa-accessible-icon"></i>
              Recent Activities
            </div>
            <table class="rec_activity">
              <thead>
                <tr>
                  <th>Task</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>ey</td>
                  <td>ey</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="top-employees">
          <div class="header">
            <i class="fa-solid fa-user-tie"></i>
              Top Employees
            </div>
            <div class="emp-card">
              <img src="./assets/randi.png" alt="">
              <span><strong>Randy <br><small>Weekly total hours worked:</small></strong></span>
              
              <span class="hawrs"><i class="fa-regular fa-clock"></i>168</span>
            </div>
            <div class="emp-card 1">
            <img src="./assets/ter.png" alt="">
            <span><strong>Lester <br><small>Weekly total hours worked:</small></strong></span>
           
            <span class="hawrs"><i class="fa-regular fa-clock"></i>124</span>

            </div>
            <div class="emp-card 2">
            <img src="./assets/ailin.png" alt="">
            <span><strong>Ailyne <br><small>Weekly total hours worked:</small></strong></span>
            
            <span class="hawrs"><i class="fa-regular fa-clock"></i>98</span>

            </div>
            <div class="emp-card 3">
            <img src="./assets/ronnel.png" alt="">
            <span><strong>Ronnie Llang <br><small>Weekly total hours worked:</small></strong></span>
            
            <span class="hawrs"><i class="fa-regular fa-clock"></i>65</span>

            </div>
            <div class="emp-card 4">
            <img src="./assets/luwi.png" alt="">
            <span><strong>Luwie <br><small>Weekly total hours worked:</small></strong></span>
            
            <span class="hawrs"><i class="fa-regular fa-clock"></i>34</span>

            </div>
          </div>
        </div>
    </div>

    <div id="predForm" class="empForm ">
    <div class="ACM-header">
      <i class="fa-solid fa-eye-low-vision"></i>
      Predict Yield
    </div><hr>
    <form id="empForm">
      <div class="form-group">
        <label for="crop">Select Crops</label>
        <select name="crop" id="crop">
          <option value="1">Dragon Fruit</option>
          <option value="2">Lettuce</option>
          <option value="3">Papaya</option>
          <option value="4">Mais</option>
          <option value="5">Rambutan</option>
          <option value="6">Talong</option>
          <option value="7">Grapes</option>
        </select>
      </div>
      <div class="form-group">
        <label for="land-area">Enter land-area (sqm.)</label>
        <input max-lenght="10" type="number" name="land_area" id="land_area"><br>
        <label for="month">Select planting month:</label>
        <select name="crop" id="crop">
          <option value="1">January</option>
          <option value="2">February</option>
          <option value="3">March</option>
          <option value="4">April</option>
          <option value="5">May</option>
          <option value="6">June</option>
          <option value="7">July</option>
          <option value="8">August</option>
          <option value="9">September</option>
          <option value="10">October</option>
          <option value="11">November</option>
          <option value="12">December</option>
        </select>
      </div>
      <div class="form-group-image">
        <br>
        <label for="prediction">Predicted Yield in KG: &nbsp&nbsp</label>
        <input type="text" name="prediction" id="prediction" readonly="readonly">
      </div>
    </form>
    <div class="pred-actions">
      <button class="cancel">Close</button>
      <button id="predict"  class="submit">Predict</button>
    </div>
  </div>


    <div class="weather-container">
      <div class="weather-section">
        <div class="weather-card">
          <div class="image-con">
            <img src="./assets/weather-Oni.jpg" alt="Oni AgriFarm View">
            <div class="svg-container">
              <div class="weather-report">
                <img class="weather-svg" src="./assets/cloudy.svg" alt="">
                <p>
                  30°C <br>
                  <small>Partly Cloudy</small>
                </p>
              </div>
            </div>
          </div>
          <div class="weather-date">
            <h3>Today</h3>
            <p id="etoo">May 9, 2024</p>
          </div>
        </div>
        <div class="weather-card">
          <div class="grey" style="margin-left: -12px;">
            <img src="./assets/sunny.svg" alt="">
            <p>
              34.5°C <br>
              <small>Sunny</small>
            </p>
          </div>
          <div>
            <div class="weather-date">
              <h3>Tommorow</h3>
              <p>May 10, 2024</p>
            </div>
          </div>
        </div>
        <div class="weather-card">
          <div>
            <div class="weather-date">
                <h3>---</h3>
                <p>May 11, 2024</p>
            </div>
          </div>
          <div class="grey" style="margin-right: -12px;">
            <img src="./assets/sunny.svg" alt="">
            <p>
              30.4°C <br>
              <small>Sunny/Cloudy</small>
            </p>
          </div>
        </div>
        <div class="weather-card">
          <div class="grey" style="margin-left: -12px;">
            <img src="./assets/sunny.svg" alt="">
            <p>
              30.5°C <br>
              <small>Sunny</small>
            </p>
          </div>
          <div>
            <div class="weather-date">
              <h3>---</h3>
              <p>May 12, 2024</p>
            </div>
          </div>
        </div>
      </div>

      <div class="section-title">
          <p>
          <i class='bx bx-chevrons-left'></i>
            WEATHER <br>
            <span>
              FORECAST
            </span>
          </p>
      </div>
    </div>
  </section>
  
  <!-- JS init -->
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
  <script defer src="./js/session-check.js"></script>  
  <script defer src="./js/script.js"></script>  
  <script defer src="./js/dash.js"></script>  

  <script>
   $(document).ready(function() {
  $("#predict").click(function(event) {
    event.preventDefault(); 
    $('.blurOverlay').addClass('active');

    var crop = $("#crop").val();
    var landArea = $("#land_area").val();
    var month = $("#month").val();
    var yieldRange = 0;

    var yieldRangeMultiplier = {
      "1": [30, 45],   // Dragon Fruit
      "2": [23, 26],    // Lettuce
      "3": [40, 60],  // Papaya
      "4": [23, 34],   // Corn
      "5": [30, 50],   // Rambutan
      "6": [17, 23],     // Eggplant
      "7": [40, 60]    // Grapes
    };

    if (month === "1" || month === "8" || month === "10" || month === "12") {
      yieldRangeMultiplier[crop][0] += 5;
      yieldRangeMultiplier[crop][1] += 5;
    }

    yieldRange = Math.floor(Math.random() * (yieldRangeMultiplier[crop][1] - yieldRangeMultiplier[crop][0] + 1)) + yieldRangeMultiplier[crop][0];
    var predictedYield = (yieldRange * landArea) / 10; 

    var adjustedYield = predictedYield - (predictedYield * 0.80);

    $("#prediction").val("Predicting...");

    setTimeout(() => {
      $("#prediction").val(adjustedYield.toFixed(2) + " kg"); 
    }, 1500);
  });

  $(document).on('click', '#predictOpen', function() {
    $('.empForm').addClass('show');
  });

  $(document).on('click', '.cancel', function() {
    $('.empForm').removeClass('show');
  });
});


  </script>
</body>
</html>