<?php

include "connection.php";

if ($_GET["action"] === "fetchData") {
  fetchDashboardData($conn); // Pass the database connection variable
}

function fetchDashboardData($conn) {
  // Retrieve total land area in square meters
    $sql_land_area = "SELECT SUM(`land_area`) AS total_land_area FROM lands";
    $result_land_area = mysqli_query($conn, $sql_land_area);
    $row_land_area = mysqli_fetch_assoc($result_land_area);
    $total_land_area_sqm = $row_land_area['total_land_area'];

  // Convert land area from square meters to hectares
  $total_land_area_hectares = $total_land_area_sqm / 10000; // 1 hectare = 10,000 square meters

  // Retrieve total sales
  $sql_sales = "SELECT SUM(sales_revenue) AS total_sales FROM sales";
  $result_sales = mysqli_query($conn, $sql_sales);
  $row_sales = mysqli_fetch_assoc($result_sales);
  $total_sales = $row_sales['total_sales'];
  $formatted_sales = number_format($total_sales); // Format sales as currency

  // Retrieve total expenses
  $sql_expenses = "SELECT SUM(expenditure) AS total_expenses FROM expenses";
  $result_expenses = mysqli_query($conn, $sql_expenses);
  $row_expenses = mysqli_fetch_assoc($result_expenses);
  $total_expenses = $row_expenses['total_expenses'];

  // Calculate profit
  $profit = $total_sales - $total_expenses;
  $formatted_profit = number_format($profit); // Format profit as currency

  // Retrieve crops count
  $sql_crops_count = "SELECT COUNT(crop_id) AS crops_count FROM crops";
  $result_crops_count = mysqli_query($conn, $sql_crops_count);
  $row_crops_count = mysqli_fetch_assoc($result_crops_count);
  $crops_count = $row_crops_count['crops_count'];

  // Prepare data response
  $data = [
    'total_sales' => $formatted_sales,
    'total_land_area' => $total_land_area_hectares,
    'profit' => $formatted_profit,
    'crops_count' => $crops_count
  ];

  // Send the data response as JSON
  echo json_encode(['data' => $data]);
}

?>