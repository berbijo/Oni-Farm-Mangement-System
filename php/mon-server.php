<?php

include "connection.php";


if ($_GET["action"] === "fetchSales") {
  $sql = "SELECT * FROM `sales`";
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

if ($_GET["action"] === "fetchExpense") {
  $sql = "SELECT * FROM `expenses`";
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


if ($_GET["action"] === "deleteSales") {
  $id = $_POST["id"];

  $sql = "DELETE FROM sales WHERE `sales_id` = '$id'";

  if (mysqli_query($conn, $sql)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Sales deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete Sales"
    ]);
  }
}

if ($_GET["action"] === "deleteExpense") {
  $id = $_POST["id"];

  $sql = "DELETE FROM expenses WHERE `expense_id` = '$id'";

  if (mysqli_query($conn, $sql)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Expense deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete Expense"
    ]);
  }
}

if ($_GET["action"] === "editSales") {
  if (!empty($_POST["harvested_kg"]) && !empty($_POST["total_sales"])) {
    $sales_id = $_POST["sales_id"];
    $sales = $_POST["total_sales"];
    $harvest = $_POST["harvested_kg"];

    $sql = "UPDATE `sales` SET `sales_revenue`='$sales',`total_harvest`='$harvest' WHERE `sales_id`='$sales_id'";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Sales Updated successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to update"
      ]);
    }
    } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}

if ($_GET["action"] === "editExpense") {
  if (!empty($_POST["expenditure"])) {
    $expense_id = $_POST["expense_id"];
    $expense = $_POST["expenditure"];

    $sql = "UPDATE `expenses` SET `expenditure` = '$expense' WHERE `expense_id`='$expense_id'";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Expense Updated successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to update"
      ]);
    }
    } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


?>