<?php
  include "connection.php";

  if (isset($_POST['email'])){

    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    $select_user = "SELECT * FROM `user` WHERE email = '$email' AND password = '$password'";
    $sql_run = mysqli_query($conn, $select_user);
    $data = $sql_run->fetch_assoc();

    if(mysqli_num_rows($sql_run) > 0){
      $_SESSION['user_id'] = $data['user_id'];
      $_SESSION['login'] = true;
      echo "success";
    }
  }

  if (isset($_GET["action"]) && $_GET["action"] === "fetchUser") {
    $id = $_SESSION["user_id"];
    $sql = "SELECT * FROM user WHERE `user_id` = $id";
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
        "message" => "No user found with this id"
      ]);
    }
  }


  if (isset($_GET["action"]) && $_GET["action"] === "fetchRegs") {
    $sql = "SELECT * FROM registers WHERE status = 'no'";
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


  
  if (isset($_GET["action"]) && $_GET["action"] === "updateUser") {
      $user_id = $_POST["user_id"];
      $nickname = $_POST["user-nickname"];
      $curr_pass = $_POST["curr-pass"];
      $new_pass = $_POST["new-pass"];
      $image_old = $_POST["image_old"];
  
      $fetch_pass_sql = "SELECT `password` FROM `user` WHERE `user_id` = '$user_id'";
      $fetch_pass_result = mysqli_query($conn, $fetch_pass_sql);
      $fetch_pass_row = mysqli_fetch_assoc($fetch_pass_result);
      $current_password = $fetch_pass_row["password"];
  
      $is_password_valid = ($current_password === $curr_pass);
  
      if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $image_name = $image['name'];
        $image_tmp = $image['tmp_name'];
        $image_destination = "uploads/" . $image_name;
        move_uploaded_file($image_tmp, $image_destination);
        $new_user_pic = $image_name;

        $get_user_pic_sql = "SELECT `user_pic` FROM `user` WHERE `user_id` = '$user_id'";
        $get_user_pic_result = mysqli_query($conn, $get_user_pic_sql);
        $get_user_pic_row = mysqli_fetch_assoc($get_user_pic_result);
        $current_user_pic = $get_user_pic_row['user_pic'];

        $update_user_pic_sql = "UPDATE `user` SET `user_pic` = '$new_user_pic' WHERE `user_id` = '$user_id'";
        mysqli_query($conn, $update_user_pic_sql);

        if (!empty($current_user_pic)) {
            $old_image_path = "uploads/" . $current_user_pic;
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
        }
      }
  
      if (!empty($nickname)) {
          $update_nickname_sql = "UPDATE `user` SET `nickname` = '$nickname' WHERE `user_id` = '$user_id'";
          mysqli_query($conn, $update_nickname_sql);
      }
  
      if (!empty($new_pass) && !empty($curr_pass) && $is_password_valid) {
          $update_password_sql = "UPDATE `user` SET `password` = '$new_pass' WHERE `user_id` = '$user_id'";
          mysqli_query($conn, $update_password_sql);
      }
  
      echo json_encode([
          "statusCode" => 200,
          "message" => "Information updated successfully!"
      ]);
  }


  if (isset($_GET["action"]) && $_GET["action"] === "AcceptReg") {
    $id = $_POST["id"];

    $select_query = "SELECT * FROM registers WHERE `reg_id` = '$id'";
    $select_result = mysqli_query($conn, $select_query);
    $row = mysqli_fetch_assoc($select_result);

    if ($row) {
        $delete_query = "DELETE FROM registers WHERE `reg_id` = '$id'";
        $delete_result = mysqli_query($conn, $delete_query);

        if ($delete_result) {
            $insert_query = "INSERT INTO user (`email`, `nickname`, `user_pic`, `password`) VALUES ('{$row['email']}', 'new registree', 'users.png', '{$row['password']}')";
            $insert_result = mysqli_query($conn, $insert_query);

            if ($insert_result) {
                echo json_encode([
                    "statusCode" => 200,
                    "message" => "Registration accepted and user created successfully!"
                ]);
            } else {
                echo json_encode([
                    "statusCode" => 500,
                    "message" => "Failed to create user"
                ]);
            }
        } else {
            echo json_encode([
                "statusCode" => 500,
                "message" => "Failed to delete registration"
            ]);
        }
    } else {
        echo json_encode([
            "statusCode" => 404,
            "message" => "Registration not found"
        ]);
    }
}


?>
