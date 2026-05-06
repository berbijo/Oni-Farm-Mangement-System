<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <span id="nickname-prev2"></span>
  
  <div class="user-tool">
    <span id="user_edit"><i class="fa-regular fa-pen-to-square"></i>Edit Details</span>
    <span id="user_register"><i class="fa-solid fa-list-check"></i>Registers</span>
    <span id="logout2"><i class="fa-solid fa-right-from-bracket"></i>Logout</span>
  </div>

  <div class="user-edit">
    <div class="user-pic">
      <div class="pic-div">
        <i id="editUserPic" class="fa-solid fa-pen"></i>
        <img id="eto" class="user_preview_img" src="./assets/login-bg.jpg" alt="">
      </div>
      <div class="name-div">
        <span>Good Day!</span>
        <span id='nickname-prev'></span>
      </div>
    </div>
    <div class="form-div">
      <form id="userForm" action="" method="POST">
        <label for="user-nickname">Enter new nickname:</label><br>
        <input type="text" name="user-nickname" id="user-nickname"><br>
        <label for="curr-pass">Please Enter current password</label><br>
        <input type="password" name="curr-pass" id="curr-pass"><br>
        <label for="new-pass">Please enter new password</label><br>
        <input type="password" name="new-pass" id="new-pass"><br>
        <input type="file" id="user_pic" style="display: none;" class="image" name="image" accept="image/*">
        <input type="hidden" name="image_old" id="user_image_old">
        <input type="hidden" name="user_id" id="user_id">
      </form>
      <button class="cancel">Close</button>
      <button class="update" type='submit' form="userForm">Update</button>
    </div>
    <div class="reg-div">
      <h6>Manage Registers</h6>
      <table class="register">
        <thead>
          <tr>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
    <button class="user_back">Back</button>
  </div>

</body>
</html>

