<?php

include "functions.php";

if(isset($_SESSION['user_id'])){
  echo json_encode(array("status" => "success"));
}elseif(isset($_POST["type"])){
  session_start();
  session_unset();
  session_destroy();
  header('location:index.php');
}else{
  echo json_encode(array("status" => "error"));
}

?>