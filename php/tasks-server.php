<?php

include "connection.php";

if ($_GET["action"] === "fetchTaskData") {
  $sql = "SELECT tasks.*, GROUP_CONCAT(employees.emp_pic) AS emp_pics, GROUP_CONCAT(employees.emp_name) AS emp_names
          FROM tasks
          INNER JOIN task_emp ON task_emp.task_id = tasks.task_id
          INNER JOIN employees ON employees.emp_id = task_emp.emp_id
          GROUP BY tasks.task_id";
  $result = mysqli_query($conn, $sql);
  $data = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $row['emp_pics'] = explode(',', $row['emp_pics']); 
    $row['emp_names'] = explode(',', $row['emp_names']); 
    $data[] = $row;
  }
  mysqli_close($conn);
  header('Content-Type: application/json');
  echo json_encode([
    "data" => $data
  ]);
}

if ($_GET["action"] === "insertTask") {
  if (!empty($_POST["task_title"]) && !empty($_POST["employees"]) && !empty($_POST["task_deadline"])) {

    $task_title = $_POST["task_title"];
    $task_desc = $_POST["task_desc"];
    $task_dead = $_POST["task_deadline"];
    $resources = $_POST["resources"] ?? [];
    $employees = $_POST["employees"];
    $res_add = $_POST["res_add"] ?? [];

    $stmt = $conn->prepare("INSERT INTO `tasks`(`task_title`, `task_desc`, `task_deadline`) VALUES (?,?,?)");
    $stmt->bind_param("sss", $task_title, $task_desc, $task_dead);
    $stmt->execute();
    $task_id = $stmt->insert_id;
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO `task_emp`(`task_id`, `emp_id`) VALUES (?,?)");
    if (!empty($employees)) {
      foreach ($employees as $employee) {
        $stmt->bind_param("ss", $task_id, $employee);
        $stmt->execute();

        $updateStmt = $conn->prepare("UPDATE employees SET emp_status = 'assigned' WHERE emp_id = ?");
        $updateStmt->bind_param("s", $employee);
        $updateStmt->execute();
        $updateStmt->close();
      }
    }
    $stmt->close();
    
    
    $stmt = $conn->prepare("INSERT INTO `task_res`(`task_id`, `resource_id`, `quantity`) VALUES (?,?, ?)");
    if (!empty($resources)) {
      foreach ($resources as $resource) {
        $quantity = $res_add[$resource];
        $stmt->bind_param("sss", $task_id, $resource, $quantity);
        $stmt->execute();

        $updateStmt = $conn->prepare("UPDATE resources SET quantity = quantity - ? WHERE resource_id = ?");
        $updateStmt->bind_param("ss", $quantity, $resource);
        $updateStmt->execute();
        $updateStmt->close();
      }
    }
    $stmt->close();

    echo json_encode([
      "statusCode" => 200,
      "message" => "Task inserted successfully"
    ]);

  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


// function delCom($task_id) {
//   $task_id = $task_id;

//   $sql_update_employees = "UPDATE employees
//                            SET emp_status = 'un-assigned'
//                            WHERE emp_id IN (
//                              SELECT emp_id
//                              FROM task_emp
//                              WHERE task_id = '$task_id'
//                            );";
//   $sql_update_resources = "UPDATE resources
//                            INNER JOIN task_res ON resources.resource_id = task_res.resource_id
//                            SET resources.quantity = resources.quantity + task_res.quantity
//                            WHERE resources.nature = 'Equipment'
//                              AND task_res.task_id = '$task_id';";

//   $sql_delete_task = "DELETE FROM tasks WHERE task_id = '$task_id';";

//   mysqli_query($conn, $sql_update_employees);
//   mysqli_query($conn, $sql_update_resources);
//   mysqli_query($conn, $sql_delete_task);
// }


if ($_GET["action"] === "delCom") {
  if (!empty($_POST["total_expense"])) {
    $task_id = $_POST["task_id"];
    $expense = $_POST["total_expense"];

    $query = "INSERT INTO `expenses`(`nature`, `task_id`, `expenditure`) VALUES ('Task', '$task_id', '$expense')";


    if (mysqli_query($conn, $query)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Expense Recorded!"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to add expense"
      ]);
    }
    } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


if ($_GET["action"] === "addEmp") {
  if (!empty($_POST["emp_name"]) && !empty($_POST["emp_contact"])) {

    $emp_name = $_POST["emp_name"];
    $emp_contact = $_POST["emp_contact"];


    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
      $original_name = uniqid() . "_" . $_FILES["image"]["name"];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      move_uploaded_file($image_tmp_name, 'uploads/'.$original_name);
    } else {
      $original_name = "users" . uniqid() . ".jpg"; 
      $default_image_path = 'uploads/users.jpg';
      copy($default_image_path, 'uploads/'.$original_name);
    }

    $sql = "INSERT INTO `employees`(`emp_name`, `emp_contact`, `emp_pic`) VALUES ('$emp_name','$emp_contact','$original_name')";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Employee added successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to insert data"
      ]);
    }
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


// Function to update the rem_time column hourly
function updateRemTimeHourly($conn, $task_id) {
  // Get the current rem_time for the task
  $rem_time_sql = "SELECT `rem_time` FROM `tasks` WHERE `task_id`='$task_id'";
  $rem_time_result = mysqli_query($conn, $rem_time_sql);
  $rem_time_row = mysqli_fetch_assoc($rem_time_result);
  $rem_time = $rem_time_row['rem_time'];

  // Subtract an hour from the rem_time
  $new_rem_time = $rem_time - 1;
  if ($new_rem_time < 0) {
      $new_rem_time = 0;
  }

  // Update the rem_time in the tasks table
  $update_rem_time_sql = "UPDATE `tasks` SET `rem_time`='$new_rem_time' WHERE `task_id`='$task_id'";
  mysqli_query($conn, $update_rem_time_sql);
}

if ($_GET["action"] === "updateTaskStatus") {
  if (!empty($_POST["id"]) && !empty($_POST["status"])) {

      $task_id = $_POST["id"];
      $status = trim($_POST["status"]);

      $res_status = strtoupper($status);
      $remaining_time = '';

      if ($status === 'on going') {
        $date_started = date('Y-m-d H:i:s');
        $sql = "UPDATE `tasks` SET `task_status`='$status', `date_started`='$date_started' WHERE `task_id`='$task_id'";

        $deadline_sql = "SELECT `task_deadline` FROM `tasks` WHERE `task_id`='$task_id'";
        $deadline_result = mysqli_query($conn, $deadline_sql);
        $deadline_row = mysqli_fetch_assoc($deadline_result);
        $task_deadline = $deadline_row['task_deadline'];

        $remaining_time = getTimeDifference($date_started, $task_deadline);

        $update_rem_time_sql = "UPDATE `tasks` SET `rem_time`='$remaining_time' WHERE `task_id`='$task_id'";
        mysqli_query($conn, $update_rem_time_sql);

        updateRemTimeHourly($conn, $task_id);
      } else if ($status === 'accomplished') {
          $date_done = date('Y-m-d H:i:s');
          $sql = "UPDATE `tasks` SET `task_status`='$status', `date_done`='$date_done' WHERE `task_id`='$task_id'";
          $date_started_sql = "SELECT `date_started` FROM `tasks` WHERE `task_id`='$task_id'";
          $date_started_result = mysqli_query($conn, $date_started_sql);
          $date_started_row = mysqli_fetch_assoc($date_started_result);
          $date_started = $date_started_row['date_started'];
          $time_spent = getTimeDifference($date_started, $date_done);
          $update_rem_time_sql = "UPDATE `tasks` SET `rem_time`= 0 WHERE `task_id`='$task_id'";
          mysqli_query($conn, $update_rem_time_sql);

          $update_hours_sql = "UPDATE employees 
          SET weekly_hoursworked = weekly_hoursworked + $time_spent,
              monthly_hoursworked = monthly_hoursworked + $time_spent
          WHERE emp_id IN (
              SELECT emp_id
              FROM task_emp
              WHERE task_id = '$task_id'
          );";
          mysqli_query($conn, $update_hours_sql);


          $sql_update_employees = "UPDATE employees
                           SET emp_status = 'un-assigned'
                           WHERE emp_id IN (
                             SELECT emp_id
                             FROM task_emp
                             WHERE task_id = '$task_id'
                           );";
                            $sql_update_resources = "UPDATE resources
                           INNER JOIN task_res ON resources.resource_id = task_res.resource_id
                           SET resources.quantity = resources.quantity + task_res.quantity
                           WHERE resources.nature = 'Equipment'
                             AND task_res.task_id = '$task_id';";

                            $sql_delete_task = "DELETE FROM tasks WHERE task_id = '$task_id';";

                            mysqli_query($conn, $sql_update_employees);
                            mysqli_query($conn, $sql_update_resources);
                            mysqli_query($conn, $sql_delete_task);
      } else {
          $sql = "UPDATE `tasks` SET `task_status`='$status', `date_started`= NULL WHERE `task_id`='$task_id'";
          $update_rem_time_sql = "UPDATE `tasks` SET `rem_time`= 0 WHERE `task_id`='$task_id'";
          mysqli_query($conn, $update_rem_time_sql);
      }

      if (mysqli_query($conn, $sql)) {
          echo json_encode([
              "statusCode" => 200,
              "message" => "Task set to " . $res_status . " successfully!",
              "remaining_time" => $remaining_time
          ]);
      } else {
          echo json_encode([
              "statusCode" => 500,
              "message" => "Failed to update data"
          ]);
      }
  } else {
      echo json_encode([
          "statusCode" => 400,
          "message" => "Please fill all the required fields"
      ]);
  }
}


function getTimeDifference($start, $end) {
  date_default_timezone_set('Asia/Manila'); // Set the time zone to Asia/Manila

  $startDateTime = new DateTime($start);
  $endDateTime = new DateTime($end);
  $interval = $startDateTime->diff($endDateTime);

  // Calculate total hours ignoring days
  $hours = $interval->h + ($interval->days * 24);
  return $hours;
}


if ($_GET["action"] === "deleteTask") {
  $task_id = $_POST["id"];

  $sql_update_employees = "UPDATE employees
                           SET emp_status = 'un-assigned'
                           WHERE emp_id IN (
                             SELECT emp_id
                             FROM task_emp
                             WHERE task_id = '$task_id'
                           );";
  $sql_update_resources = "UPDATE resources
                           INNER JOIN task_res ON resources.resource_id = task_res.resource_id
                           SET resources.quantity = resources.quantity + task_res.quantity
                           WHERE resources.nature = 'Equipment'
                             AND task_res.task_id = '$task_id';";

  $sql_delete_task = "DELETE FROM tasks WHERE task_id = '$task_id';";

  if (mysqli_query($conn, $sql_update_employees) && mysqli_query($conn, $sql_update_resources) && mysqli_query($conn, $sql_delete_task)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Task deleted successfully!"
    ]);
  } else {
    $error_messages = [];
    if (!mysqli_query($conn, $sql_update_employees)) {
      $error_messages[] = "Failed to update employees";
    }
    if (!mysqli_query($conn, $sql_update_resources)) {
      $error_messages[] = "Failed to update resources";
    }
    if (!mysqli_query($conn, $sql_delete_task)) {
      $error_messages[] = "Failed to delete task";
    }
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete task",
      "errors" => $error_messages
    ]);
  }
}


//Employees

if ($_GET["action"] === "fetchEmployees") {
  $sql = "SELECT * FROM `employees`";
  $result = mysqli_query($conn, $sql);
  $data = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
  }
  mysqli_close($conn);
  header('Content-Type: application/json');
  echo json_encode([
    "data" => $data
  ]);
}


if ($_GET["action"] === "fetchSingleEmp") {
  $id = $_POST["id"];
  $sql = "SELECT * FROM employees WHERE `emp_id` = $id";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    header("Content-Type: application/json");
    echo json_encode([
      "statusCode" => 200,
      "data" => $data
    ]);
  } else {
    echo json_encode([
      "statusCode" => 404,
      "message" => "No employee found with this id"
    ]);
  }
  mysqli_close($conn);
}


if ($_GET["action"] === "fetchAll") {

  $sql_emp = "SELECT * FROM employees WHERE emp_status = 'un-assigned'";
  $sql_res = "SELECT * FROM resources WHERE quantity != 0";

  $result_emp = mysqli_query($conn, $sql_emp);
  $result_res = mysqli_query($conn, $sql_res);
  $data = [];

  while ($row_emp = mysqli_fetch_assoc($result_emp)) {
    $data[] = $row_emp;
  }

  while ($row_res = mysqli_fetch_assoc($result_res)) {
    $data[] = $row_res;
  }

  mysqli_close($conn);
  header('Content-Type: application/json');
  echo json_encode([
    "data" => $data
  ]);
}


if ($_GET["action"] === "fetchNotAdded") {
  $task_id = $_POST["id"];
  $query_emp = "SELECT emp_id FROM task_emp WHERE task_id = '$task_id'";
  $query_res = "SELECT resource_id FROM task_res WHERE task_id = '$task_id'";

  $result_emp = $conn->query($query_emp);
  $result_res = $conn->query($query_res);

  if ($result_emp && $result_res) {
    $existingEmpIds = array();
    $existingResIds = array();

    while ($row_emp = $result_emp->fetch_assoc()) {
      $existingEmpIds[] = $row_emp['emp_id'];
    }

    while ($row_res = $result_res->fetch_assoc()) {
      $existingResIds[] = $row_res['resource_id'];
    }

    $sql_emp = "SELECT * FROM employees";
    $sql_res = "SELECT * FROM resources";

    if (!empty($existingEmpIds)) {
      $sql_emp .= " WHERE emp_id NOT IN (" . implode(",", $existingEmpIds) . ")";
    }

    if (!empty($existingResIds)) {
      $sql_res .= " WHERE resource_id NOT IN (" . implode(",", $existingResIds) . ")";
    }

    $result_emp = mysqli_query($conn, $sql_emp);
    $result_res = mysqli_query($conn, $sql_res);
    $data = [];

    while ($row_emp = mysqli_fetch_assoc($result_emp)) {
      $data[] = $row_emp;
    }

    while ($row_res = mysqli_fetch_assoc($result_res)) {
      $data[] = $row_res;
    }

    mysqli_close($conn);
    header('Content-Type: application/json');
    echo json_encode([
      "data" => $data
    ]);
  } else {
    echo "Error executing the query: " . $conn->error;
  }
}


if ($_GET["action"] === "editEmp") {
  if (!empty($_POST["emp_name"]) && !empty($_POST["emp_contact"])) {

    $emp_id = $_POST["emp_id"];
    $emp_name = $_POST["emp_name"];
    $emp_contact = $_POST["emp_contact"];

    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
      $original_name = uniqid() . "_" . $_FILES["image"]["name"];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      move_uploaded_file($image_tmp_name, 'uploads/'.$original_name);
      unlink("uploads/" . $_POST["image_old"]);
    } else {
      $original_name = $_POST["image_old"];
    }

    $sql = "UPDATE `employees` SET `emp_name`='$emp_name',`emp_contact`='$emp_contact',`emp_pic`='$original_name' WHERE `emp_id`='$emp_id'";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Employee updated successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to update data"
      ]);
    }
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


if ($_GET["action"] === "deleteEmployee") {
  $id = $_POST["id"];
  $delete_image = $_POST["image"];

  $sql = "DELETE FROM employees WHERE `emp_id` = '$id'";

  if (mysqli_query($conn, $sql)) {
    unlink("uploads/" . $delete_image);
    echo json_encode([
      "statusCode" => 200,
      "message" => "Employee removed successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete crop"
    ]);
  }
}

// Resources

if ($_GET["action"] === "fetchResources") {
  $sql = "SELECT * FROM `resources`";
  $result = mysqli_query($conn, $sql);
  $data = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
  }
  mysqli_close($conn);
  header('Content-Type: application/json');
  echo json_encode([
    "data" => $data
  ]);
}


if ($_GET["action"] === "fetchSingleRes") {
  $id = $_POST["id"];
  $sql = "SELECT * FROM resources WHERE `resource_id` = $id";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    header("Content-Type: application/json");
    echo json_encode([
      "statusCode" => 200,
      "data" => $data
    ]);
  } else {
    echo json_encode([
      "statusCode" => 404,
      "message" => "No resource found with this id"
    ]);
  }
  mysqli_close($conn);
}


if ($_GET["action"] === "addResource") {
  if (!empty($_POST["res_name"]) && !empty($_POST["quantity"])) {

    $res_name = $_POST["res_name"];
    $res_desc = $_POST["res_desc"] !== "" ? $_POST["res_desc"] : NULL;
    $nature = $_POST["nature"];
    $quantity = $_POST["quantity"];
    $unit = $_POST["unit"];

    $columns = "`res_name`, `nature`, `quantity`, `unit`";
    $values = "'$res_name', '$nature', '$quantity', '$unit'";

    if ($res_desc !== NULL) {
      $columns .= ", `res_desc`";
      $values .= ", '$res_desc'";
    }

    $sql = "INSERT INTO `resources` ($columns) VALUES ($values)";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Resource added successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to insert data"
      ]);
    }
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


if ($_GET["action"] === "editResource") {
  if (!empty($_POST["res_name"]) && !empty($_POST["quantity"])) {

    $res_id = $_POST["res_id"];
    $res_name = $_POST["res_name"];
    $nature = $_POST["nature"];
    $res_desc = $_POST["res_desc"];
    $quantity = $_POST["quantity"];
    $unit = $_POST["unit"];

    $sql = "UPDATE `resources` SET `res_name`='$res_name',`nature`='$nature',`res_desc`='$res_desc', `quantity`='$quantity', `unit`='$unit' WHERE `resource_id`='$res_id'";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Resource updated successfully!"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to update data"
      ]);
    }
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


if ($_GET["action"] === "deleteResource") {
  $id = $_POST["id"];

  $sql = "DELETE FROM resources WHERE `resource_id` = '$id'";

  if (mysqli_query($conn, $sql)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Resource deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete Resource"
    ]);
  }
}
?>