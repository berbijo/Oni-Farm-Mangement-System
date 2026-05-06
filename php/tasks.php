<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oni > Tasks</title>
  <!-- CSS Init -->
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="./styles/sidebarStyle.css">
  <link rel="stylesheet" href="./styles/taskStyle.css">
  <link rel="stylesheet" href="./styles/Overlay.css">
  <link rel="stylesheet" href="./styles/sectionStyle.css">
  <link rel="stylesheet" href="./styles/yieldStyle.css">
  <!-- icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>

<?php include "confirm_modals.php"; ?>
<?php include "form_modals_tasks.php"; ?>
<div class="formOverlay"></div>
<div class="stat-loader">Updating Task <br> <div class="loader"></div></div>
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
          <li class="menu-link selected">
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
      MANAGE TASKS
      <div class="user">
        <img id="mainpic-prev" src="" alt="" srcset="">
        <?php include "user.php"; ?>
      </div>
    </div>

    <div class="tasks-navigator">
      <ul class="navs">
        <li class="nav task1 on">Task Board</li>
        <li class="nav task2">Employees / Assignee</li>
        <li class="nav task3">Resources</li>
      </ul>
    </div>

    <div class="section-content">
      <div class="task-board-container">
        <div class="task-status todo">
          <h3>TO DO <i id="addAll" class='bx bxs-plus-circle addTask'></i></h3>
        </div>
        <div class="task-status on-going">
          <h3>ON GOING</h3>
        </div>
        <div class="task-status accomplished">
          <h3>ACCOMPLISHED</h3>
        </div>
      </div>
  
      <div class="empBody">
        <button id="addEmp">
          <i class='bx bx-plus-medical'></i>
          Add Employee
        </button>
        <div class="taskEmployee">
          <table class="taskTB">
            <thead>
              <tr>
                <th>Name & Contact</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>

      <div class="resBody">
        <button id="addRes">
          <i class='bx bx-plus-medical'></i>
          Add Resources
        </button>
        <div class="taskRes">
          <table class="resTB">
            <thead>
              <tr>
                <th>Resource</th>
                <th>Nature</th>
                <th>Description</th>
                <th>Unused Quantity</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    </div>


      


  </section>
  
  <!-- JS init -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <script src="./js/script.js"></script>
  <script src="./js/session-check.js"></script>

</body>
</html>