<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- Component Libraries Init -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/css/multi-select-tag.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>

  <?php include "success-notif.php"; ?>

  <!-- Forms For Task -->
  
  <div id="form" class="taskForm">
    <div class="taskForm-header">
    <i class='bx bxs-plus-circle'></i>
      ADD TASKS
    </div><hr>
    <form id="taskForm" method="POST">
      <div class="form-group">
        <input type="hidden" name="task_id" id="task_id">
        <label for="task_title">Task Name/Title: </label>
        <input type="text" name="task_title" id="task_title"><br>
        <label for="task_duration">Set Task Deadline </label>  
        <input type="datetime-local" name="task_deadline" id="task_deadline">
      </div>
      <div class="form-group">
      </div>
      <div class="form-group">
        <label for="task_desc">Description  <small>(Optional)</small></label>
        <textarea id="task_desc" name="task_desc" rows="4" cols="55"></textarea>
      </div>
    </form>
    <div class="task-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="taskForm" class="submit">Add</button>
    </div>
  </div>

  <div id="form" class="empForm">
    <div class="ACM-header">
      <i class="fa-solid fa-circle-plus"></i>
      ADD EMPLOYEE
    </div><hr>
    <form id="empForm" method="POST">
      <div class="form-group">
        <label for="emp_name">Employee's Name</label>
        <input type="text" name="emp_name" id="emp_name">
        <input type="hidden" name="emp_id" id="emp_id">
      </div>
      <div class="form-group">
        <label for="emp_contact">Employee's Contact No.</label>
        <input max-lenght="10" type="number" name="emp_contact" id="emp_contact">
      </div>
      <div class="form-group-image">
        <div class="preview">
          <img class="preview_img" src="./assets/users.jpg" alt="">
        </div>
        <div class="upload-box">
          <input type="file" class="image" name="image" accept="image/*">
          <input type="hidden" name="image_old" id="image_old">
          <span><strong>Choose an image...</strong><br>or drag and drop file here</span>
        </div>
      </div>
    </form>
    <div class="emp-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="empForm" class="submit">Add Employee</button>
    </div>
  </div>

  <div id="form" class="resForm">
    <div class="ACM-header">
      <i class="fa-solid fa-circle-plus"></i>
      ADD RESOURCE
    </div><hr>
    <form id="resForm" method="POST">
      <div class="form-group">
        <label for="res_name">Resource Name</label>
        <input type="text" name="res_name" id="res_name">
        <input type="hidden" name="res_id" id="res_id">
      </div>
      <div class="form-group">
        <div class="form-group-price">
          <label for="quantity">Quantity</label>
          <input type="number" min="0" name="quantity" id="quantity">
        </div>
        <div class="form-group-class">
          <label for="unit">Resource Unit</label>
          <select name="unit" id="unit">
            <option value="">None</option>
            <option value="kg">kg (kilogram)</option>
            <option value="pcs.">pcs. (pieces)</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label for="unit">Resource Type</label>
          <select name="nature" id="nature">
            <option value="None">None</option>
            <option value="Equipment">Equipment</option>
            <option value="Perishable">Perishable</option>
          </select>
        <label for="res_desc">Description   <small>(Optional)</small></label>
        <textarea id="res_desc" name="res_desc" rows="4" cols="55"></textarea>
      </div>
    </form>
    <div class="res-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="resForm" class="submit">Add Resource</button>
    </div>
  </div>


  <!-- Component Libraries Init -->
  <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/js/multi-select-tag.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <!-- Local JS -->
  <script defer src="./js/tasks-function.js"></script>
</body>
</html>