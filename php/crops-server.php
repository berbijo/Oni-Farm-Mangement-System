<?php

include "connection.php";


if ($_GET["action"] === "fetchCropData") {
  $sql = "SELECT * FROM crops";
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


if ($_GET["action"] === "fetchSingleCrop") {
  $id = $_POST["id"];
  $sql = "SELECT * FROM crops WHERE `crop_id` = $id";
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
      "message" => "No crops found with this id"
    ]);
  }
  mysqli_close($conn);
}

if ($_GET["action"] === "fetchNotAddedCrops") {
  $land_id = $_POST["land_id"];
  $query = "SELECT crop_id FROM farmland WHERE land_id = '$land_id'";

  $result = $conn->query($query);

  if ($result) {
    $existingCropIds = array();
    
    while ($row = $result->fetch_assoc()) {
      $existingCropIds[] = $row['crop_id'];
    }
    
    $sql = "SELECT * FROM crops";

    if (!empty($existingCropIds)) {
      $sql .= " WHERE crop_id NOT IN (" . implode(",", $existingCropIds) . ")";
    }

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
  } else {
    echo "Error executing the query: " . $conn->error;
  }
}

if ($_GET["action"] === "insertCrop") {
  if (!empty($_POST["crop_name"]) && !empty($_POST["crop_price"])) {

    $crop_name = $_POST["crop_name"];
    $crop_class = $_POST["crop_class"];
    $crop_price = $_POST["crop_price"];
    $crop_desc = $_POST["crop_desc"];
    $rand = rand(0, 99999999);


    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
      $original_name = uniqid() . "_" . $_FILES["image"]["name"];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      move_uploaded_file($image_tmp_name, 'uploads/'.$original_name);
    } else {
      $original_name = "LOGO" . uniqid() . ".png"; 
      $default_image_path = 'uploads/LOGO.png';
      copy($default_image_path, 'uploads/'.$original_name);
    }

    $sql = "INSERT INTO `crops`(`crop_id`, `crop_name`, `crop_class`, `crop_image`, `crop_desc`, `crop_price`) VALUES (NULL,'$crop_name','$crop_class','$original_name','$crop_desc','$crop_price')";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Crop added successfully"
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


if ($_GET["action"] === "editCrop") {
  if (!empty($_POST["crop_name"]) && !empty($_POST["crop_price"])) {

    $crop_id = $_POST["crop_id"];
    $crop_name = $_POST["crop_name"];
    $crop_class = $_POST["crop_class"];
    $crop_price = $_POST["crop_price"];
    $crop_desc = $_POST["crop_desc"];

    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
      $original_name = uniqid() . "_" . $_FILES["image"]["name"];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      move_uploaded_file($image_tmp_name, 'uploads/'.$original_name);
      unlink("uploads/" . $_POST["image_old"]);
    } else {
      $original_name = $_POST["image_old"];
    }

    $sql = "UPDATE `crops` SET `crop_name`='$crop_name',`crop_class`='$crop_class',`crop_price`='$crop_price',`crop_desc`='$crop_desc',`crop_image`='$original_name' WHERE `crop_id`='$crop_id'";

    if (mysqli_query($conn, $sql)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Crop updated successfully"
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

if ($_GET["action"] === "deleteCrop") {
  $id = $_POST["id"];
  $delete_image = $_POST["image"];

  $sql = "DELETE FROM crops WHERE `crop_id` = '$id'";

  if (mysqli_query($conn, $sql)) {
    unlink("uploads/" . $delete_image);
    echo json_encode([
      "statusCode" => 200,
      "message" => "Crop deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete crop"
    ]);
  }
}

// for Lands

if ($_GET["action"] === "fetchLandData") {
  $sql = "SELECT * FROM lands";
  $result = mysqli_query($conn, $sql);
  $data = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $land_id = $row['land_id']; 
    $data[] = $row;
    
    $check = "SELECT * FROM farmland WHERE land_id = $land_id";
    $result_check = mysqli_query($conn, $check);

    if ($result_check && mysqli_num_rows($result_check) > 0) {
      $yes = "Yes";
      $query1 = "UPDATE `lands` SET `have_crop`='$yes' WHERE `land_id`='$land_id'";
      mysqli_query($conn, $query1);
    } else {
      $none = "None";
      $query1 = "UPDATE `lands` SET `have_crop`='$none' WHERE `land_id`='$land_id'";
      mysqli_query($conn, $query1);
    }
  }

  mysqli_close($conn);
  header('Content-Type: application/json');
  echo json_encode([
    "data" => $data
  ]);
}


if ($_GET["action"] === "fetchSingleLand") {
  $id = $_POST["id"];
  $sql = "SELECT * FROM lands WHERE `land_id` = $id";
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
      "message" => "No crops found with this id"
    ]);
  }
  mysqli_close($conn);
}


if ($_GET["action"] === "insertLand") {
  if (!empty($_POST["land_name"]) && !empty($_POST["land_area"])) {

    $land_name = $_POST["land_name"];
    $land_area = $_POST["land_area"];
    $land_desc = $_POST["land_desc"];

    $stmt = $conn->prepare("INSERT INTO `lands`(`land_id`, `land_name`, `land_area`, `land_desc`) VALUES (NULL,?,?,?)");
    $stmt->bind_param("sss", $land_name, $land_area, $land_desc);

    if ($stmt->execute()) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Land inserted successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to insert Land"
      ]);
    }
    $stmt->close();
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}

if ($_GET["action"] === "editLand") {
  if (!empty($_POST["land_id"]) && !empty($_POST["land_name"]) && !empty($_POST["land_area"])) {

    $land_id = $_POST["land_id"];
    $land_name = $_POST["land_name"];
    $land_area = $_POST["land_area"];
    $land_desc = $_POST["land_desc"];

    $stmt = $conn->prepare("UPDATE `lands` SET `land_name`=?, `land_area`=?, `land_desc`=? WHERE `land_id`=?");
    $stmt->bind_param("sssi", $land_name, $land_area, $land_desc, $land_id);

    if ($stmt->execute()) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Land updated successfully!"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to update Land"
      ]);
    }
    $stmt->close();
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}

if ($_GET["action"] === "deleteLand") {
  $id = $_POST["id"];

  $sql = "DELETE FROM lands WHERE `land_id`=$id";

  if (mysqli_query($conn, $sql)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Land deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete land"
    ]);
  }
}

// For farmland/cropland

if ($_GET["action"] === "fetchSingleCropLand") {
  $land_id = $_POST["land_id"];
  $crop_id = $_POST["crop_id"];
  $sql = "SELECT l.land_name, l.land_area, c.crop_name, c.crop_class, c.crop_price, fl.land_area AS newland_area, fl.land_id, fl.crop_id, fl.plant_date, fl.harvest_date
        FROM farmland fl 
        INNER JOIN lands l ON fl.land_id = l.land_id 
        INNER JOIN crops c ON fl.crop_id = c.crop_id
        WHERE fl.land_id = '$land_id' AND fl.crop_id = '$crop_id'";

  $result = mysqli_query($conn, $sql);
  $data = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $mappedData = [
      "land_id" => $row["land_id"],
      "crop_id" => $row["crop_id"],
      "crop_price" => $row["crop_price"],
      "crop_name" => $row["crop_name"],
      "crop_class" => $row["crop_class"],
      "land_name" => $row["land_name"],
      "newland_area" => $row["newland_area"],
      "land_area" => $row["land_area"],
      "plant_date" => $row["plant_date"],
      "harvest_date" => $row["harvest_date"]
    ];

    $data[] = $mappedData;
  }

    mysqli_close($conn);
    header('Content-Type: application/json');
    echo json_encode([
      "data" => $data
    ]);
  }


if ($_GET["action"] === "UpdateSingleCropLand") {
  if (!empty($_POST["plant_date"]) && !empty($_POST["harvest_date"]) && !empty($_POST["price_kg"])) {
    $insert_area = !empty($_POST["newland_area"]) ? $_POST['newland_area'] : $_POST['def_area'];
    $land_id = $_POST["land_id"];
    $crop_id = $_POST["crop_id"];
    $crop_price = $_POST["price_kg"];
    $newland_area = $_POST["newland_area"];
    $plant_date = $_POST["plant_date"];
    $harvest_date = $_POST["harvest_date"];

    $sql = "UPDATE `farmland` SET `land_area`='$insert_area',`plant_date`='$plant_date',`harvest_date`='$harvest_date' 
            WHERE `crop_id`='$crop_id' AND `land_id` = '$land_id'";

    $sql1 = "UPDATE `crops` SET `crop_price` = '$crop_price' WHERE `crop_id` = '$crop_id'";

    if (mysqli_query($conn, $sql) && mysqli_query($conn, $sql1)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Crop updated successfully"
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


if ($_GET["action"] === "fetchCropLandData") {
  $land_id = $_POST["land_id"];
  $sql = "SELECT l.land_name, c.crop_name, c.crop_class, c.crop_price, fl.land_area, fl.land_id, fl.crop_id, fl.plant_date, fl.harvest_date
        FROM farmland fl 
        INNER JOIN lands l ON fl.land_id = l.land_id 
        INNER JOIN crops c ON fl.crop_id = c.crop_id
        WHERE fl.land_id = '$land_id'";

  $result = mysqli_query($conn, $sql);
  $data = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $plant_date = $row["plant_date"] !== null ? date("M, Y", strtotime($row["plant_date"])) : "";
    $harvest_date = $row["harvest_date"] !== null ? date("M, Y", strtotime($row["harvest_date"])) : "";
    $mappedData = [
      "land_id" => $row["land_id"],
      "land_name" => $row["land_name"],
      "crop_id" => $row["crop_id"],
      "crop_name" => $row["crop_name"],
      "crop_class" => $row["crop_class"],
      "crop_price" => $row["crop_price"],
      "land_area" => $row["land_area"],
      "plant_date" => $plant_date,
      "harvest_date" => $harvest_date
    ];

    $data[] = $mappedData;
  }

    mysqli_close($conn);
    header('Content-Type: application/json');
    echo json_encode([
      "data" => $data
    ]);
  }

if ($_GET["action"] === "insertCropLand") {
  if (!empty($_POST["land_id"]) && !empty($_POST["crops_add"])) {
    $land_name = $_POST["land_name"];
    $land_id = $_POST["land_id"];
    $land_crop = $_POST["crops_add"];
    $crop_area = $_POST["crops_addArea"];

    foreach ($land_crop as $crop_id) {
      $land_area = $crop_area[$crop_id]; 
      
      $query = "INSERT INTO `farmland`(`land_id`, `crop_id`, `land_area`) VALUES ('$land_id', '$crop_id', '$land_area')";
      mysqli_query($conn, $query);
    }

    if (mysqli_affected_rows($conn) > 0) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Crops added to ".$land_name." successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to add crops to land"
      ]);
    }
  } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}

if ($_GET["action"] === "deleteCropLand") {
  $crop_id = $_POST["crop_id"];
  $land_id = $_POST["land_id"];

  $sql = "DELETE FROM `farmland` WHERE `land_id`= '$land_id' AND `crop_id` = '$crop_id'";

  if (mysqli_query($conn, $sql)) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Crop deleted successfully!"
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete crop"
    ]);
  }
}

// for Harvests


if ($_GET["action"] === "fetchHarvestData") {
  $sql = "SELECT * FROM harvests";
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


if ($_GET["action"] === "harvestCrop") {
  if (!empty($_POST["harvested_kg"])) {
    $crop_id = $_POST["crop_id"];
    $crop_name = $_POST["crop_name"];
    $land_id = $_POST["land_id"];
    $land_name = $_POST["land_name"];
    $harvests = $_POST["harvested_kg"];
    $expense = $_POST["total_expense"];
    $crop_price = $_POST["crop_price"];

    $query = "INSERT INTO `harvests`(`land_name`, `crop_name`, `crop_price`, `total_harvest`) VALUES ('$land_name', '$crop_name', '$crop_price', '$harvests')";

    $query1 = "DELETE FROM `farmland` WHERE `land_id` = '$land_id' AND `crop_id` = '$crop_id'";

    $query2 = "INSERT INTO `expenses`(`nature`, `expenditure`) VALUES ('Harvest', '$expense')";


    if (mysqli_query($conn, $query) && mysqli_query($conn, $query1) && mysqli_query($conn, $query2)) {
      echo json_encode([
        "statusCode" => 200,
        "message" => "Crop added to harvests successfully"
      ]);
    } else {
      echo json_encode([
        "statusCode" => 500,
        "message" => "Failed to add crop"
      ]);
    }
    } else {
    echo json_encode([
      "statusCode" => 400,
      "message" => "Please fill all the required fields"
    ]);
  }
}


if ($_GET["action"] === "harvestSales") {
  $id = $_POST["id"];
  $price = $_POST["cropPrice"];

  $fetchSql = "SELECT * FROM harvests WHERE `harvest_id` = '$id'";
  $fetchResult = mysqli_query($conn, $fetchSql);
  $row = mysqli_fetch_assoc($fetchResult);

  $deleteSql = "DELETE FROM harvests WHERE `harvest_id` = '$id'";
  mysqli_query($conn, $deleteSql);

  $totalHarvest = floatval($row['total_harvest']);
  $price = floatval($price);

  $salesRevenue = $totalHarvest ? $totalHarvest * $price : 0;

  $insertSql = "INSERT INTO sales (land_name, crop_name, total_harvest, date_sold, sales_revenue) VALUES ('{$row['land_name']}', '{$row['crop_name']}', '{$row['total_harvest']}', '{$row['date_harvested']}', '$salesRevenue')";
  mysqli_query($conn, $insertSql);

  if (mysqli_affected_rows($conn) > 0) {
    echo json_encode([
      "statusCode" => 200,
      "message" => "Harvest marked as sold."
    ]);
  } else {
    echo json_encode([
      "statusCode" => 500,
      "message" => "Failed to delete crop or add to sales"
    ]);
  }
}


?>