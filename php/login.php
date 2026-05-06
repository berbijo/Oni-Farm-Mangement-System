<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oni > Login</title>
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

  <style>

  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');

    *{
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body{
      position: relative;
      overflow: hidden;
      background-color: var(--sidebar-color);
    }

    .bg-image{
      position: absolute;
      top: 0;
      left: 0;
      width: 550px;
      height: 100%;
    }

    .farm-name{
      position: absolute;
      margin-top: 22rem;
      left: 7.5rem;
      z-index: 3;
      font-size: 60px;
      font-weight: var(--text-bold);
      text-align: center;
      font-family: Outfit, sans-serif;
      color: white;
    }

    .content{
      height: 100%;
      position: relative;
      left: 550px;
      width: calc(100% - 550px);
      display: grid;
      place-items: center;
      
    }

    .login-container{
      height: 75%;
      width: 50%;
      background-color: var(--sidebar-color);
      /* border-radius: 15px; */
      box-shadow: rgba(17, 12, 46, 0.15) 0px 48px 100px 0px;
      padding: 2rem;
      padding-inline: 4rem;
    }

    .header{
      width: 100%;
      height: 10%;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0.5rem;
      padding: 1rem;

      p{
        font-size: 17px;
        font-weight: var(--text-medium);
        color: #8c9bf6;
        font-family: Inter, Arial, sans-serif;
      }
    }
    
    .login-form-container{

      display: block;
      opacity: 1;
      transition: var(--trans-02);

      .form-title{
        font-size: 25px;
        font-weight: 400;
        color: var(--text-dark);
        margin-top: 4rem;
      }

      form{
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 2rem;
        margin-top: 2rem;
        display: flex;
        align-items: center;

        input{
          width: 100%;
          background-color: #f3f4f6;
          border: none;
          padding: 1.2rem 1rem;
          font-size: 15px;
          border-radius: 5px;
        }

        .login-button{
          border: none;
          width: 50%;
          padding: 1.3rem 0.5rem;
          font-size: 17px;
          border-radius: 200px;
          background-image: linear-gradient(to right, #799af7, #b7a6f5, #f3aff2);
          background-size: 150%;
          background-position: left;
          font-weight: 600;
          color: white;
          cursor: pointer;
          transition: all 1s ease;
          margin-block: 1.5rem;
          margin-bottom: 3.5rem;
        }

        .login-button:is(:hover, :focus){
          background-position: right;
          transform: scale(1.005);
        }

        span{
          color: #799af7;
          margin-left: auto;
          margin-top: -1.1rem;
          margin-bottom: -1.5rem;
          font-size: 14px;
          cursor: pointer;
        }
        
      }

      hr{
        width: 90%;
        border: 1px solid #8c9bf6;
        margin-inline: auto;
        margin-bottom: 1rem;
      }

      p{
        color: var(--text-dark);
        text-align: center;
        margin-top: 5rem;

        span{
          color: #799af7;
          text-decoration: underline;
          cursor: pointer;
        }
      }
    }

    .login-form-container.closed{
      display: none;
      opacity: 0;
    }

    .signUp-form-container{

      display: none;
      opacity: 0;
      transition: var(--trans-02);
      margin-top: -1rem;

      .form-title{
        font-size: 25px;
        font-weight: 400;
        color: var(--text-dark);
        margin-top: 5rem;
      }

      form{
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 2rem;
        margin-top: 2rem;
        display: flex;
        align-items: center;

        input{
          width: 100%;
          background-color: #f3f4f6;
          border: none;
          padding: 1.2rem 1rem;
          font-size: 15px;
          border-radius: 5px;
        }

        .signUp-button{
          border: none;
          width: 50%;
          padding: 1.3rem 0.5rem;
          font-size: 17px;
          border-radius: 200px;
          background-image: linear-gradient(to right, #799af7, #b7a6f5, #f3aff2);
          background-size: 150%;
          background-position: left;
          font-weight: 600;
          color: white;
          cursor: pointer;
          transition: all 1s ease;
          margin-block: 1.5rem;
          margin-bottom: 4rem;
        }

        .signUp-button:is(:hover, :focus){
          background-position: right;
          transform: scale(1.005);
        }
        
      }

      hr{
        width: 90%;
        border: 1px solid #8c9bf6;
        margin-inline: auto;
        margin-bottom: 1rem;
      }

      p{
        color: var(--text-dark);
        text-align: center;
        margin-top: 0.4rem;

        span{
          color: #799af7;
          text-decoration: underline;
          cursor: pointer;
        }
      }
    }

    .signUp-form-container.opened{
      display: block;
      opacity: 1;
    }

    .validation{
      border: 1px solid grey;
      margin-top: 1rem;
      padding: 0.7rem;
      color: rgb(255,105,97);
      background-color: rgba(255,105,97, 0.2);
      font-weight: var(--text-medium);
      text-align: center;
      border: none;
      border-radius: 5px;
      font-size: 13px;
      display: none;
      transition: all 3s ease;
    }

    .validation.show{
      display: block;

      ~ .login-p{
        margin: 0 !important;
      }
    }

  </style>
</head>

<body>

  <?php include "success-notif.php"; ?>  

  <div class="farm-container">
    <img src="./assets/login-bg.jpg" class="bg-image" alt="" srcset="">
    <div class="farm-name">
      Oni <br> AgriFarm
    </div>
  </div>
  <div class="content">
    <div class="login-container">
      <div class="header">
        <p>
          Welcome!
        </p>
      </div>
      <div class="login-form-container">
        <div class="form-title">LOG IN</div>
        <div class="validation">Invalid Username or Password!</div>
        <form id="login-form" action="" method="post" autocomplete="off">
          <input required type="text" id="email" placeholder="Email">
          <input required type="password" id="password" placeholder="Password">
          <span>Forget Password?</span>
          <button type="submit" id="login-btn" class="login-button">
            LOGIN
          </button>
        </form>
        <p class="login-p">
          Don't have an account yet? <span id="toggleSignup"> Sign Up.</span>
        </p>
      </div>
      <div class="signUp-form-container">
        <div class="form-title">SIGN UP</div>
        <form action="">
          <input required type="text" id="newEmail" placeholder="New email">
          <input required type="password" id="newPass" placeholder="New password">
          <input required type="password" id="reNewPass" placeholder="Re-type new password">
          <button type="submit" id="signUp" class="signUp-button">
            SIGN UP
          </button>
        </form>
        <p>
          Already have an account? <span id="toggleLogin"> Log In.</span>
        </p>
      </div>
  </div>


  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script>
    let notification = document.querySelector(".notification");
    let notifProg = document.querySelector(".notif-progress");

    $(document).ready(function() {
    $('#login-form').submit(function(event) {

        event.preventDefault();
        var email = $('#email').val();
        var password = $('#password').val();

        $.ajax({
          type: 'POST',
          url: 'functions.php',
          data: {
            email: email,
            password: password
          },
          success: function(response) {
            if (response === 'success') {
              $(".notification").addClass("active")
              $(".notif-progress").addClass("active");
              setTimeout(() => {
                $(".notification").removeClass("active")
                setTimeout(() => {
                  $(".notif-progress").removeClass("active");
                }, 2000);
                setTimeout(() => {
                  window.location.assign("http://localhost/oni%20agrifarm%20prototype/dashboard.php");
                }, 600);
              }, 3000);

            }else{
              $(".validation").addClass("show");
              setTimeout(() => {
                $(".validation").removeClass("show");
              }, 3000);
            }
            }
        });
    });
});


    let toggleIN = document.getElementById('toggleLogin');
    let toggleUP = document.getElementById('toggleSignup');
    let loginForm = document.querySelector('.login-form-container');
    let signForm = document.querySelector('.signUp-form-container');
    let closeNotif = document.querySelector(".close-notif");

    toggleUP.addEventListener('click', () => {
      loginForm.classList.toggle('closed');
      signForm.classList.toggle('opened');
    });

    toggleIN.addEventListener('click', () => {
      loginForm.classList.toggle('closed');
      signForm.classList.toggle('opened');
    });

    closeNotif.addEventListener('click', () => {
      notification.classList.remove("active");
      setTimeout(() => {
      notifProg.classList.remove("active");
        
      }, 500);
    });
  </script>
</body>
</html>