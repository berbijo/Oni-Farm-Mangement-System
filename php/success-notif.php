<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <style>
    body{
      overflow-x: hidden !important;
    }

    .notification.active{
      transform: translateX(0%);
    }

    .notification{
      position: fixed;
      top: 1rem;
      right: 1rem;
      width: max-content;
      padding: 1.5rem 2rem;
      color: var(--text-dark);
      background-color: white;
      font-size: 1.1em;
      font-weight: var(--text-medium);
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 0.8rem;
      border-radius: 10px;
      border-left: 5px solid rgb(37, 176, 125);
      box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
      overflow: hidden;
      transform: translateX(calc(100% + 1rem));
      transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.35);
      z-index: 9999999;

      .icon{
        font-size: 20px;
        font-weight: bolder;
        color: rgb(37, 176, 125);
        height: 45px;
        width: 45px;
        background-color: rgba(37, 176, 125 ,0.2);
        border-radius: 50%;
        display: grid;
        place-items: center;
      }

      .title{
        font-weight: 700;
        color: rgb(37, 176, 125);
      }

      .message{
        font-weight: 500;
        color: var(--text-dark);
      }

      .notif-progress{
        position: absolute;
        height: 3px;
        width: 100%;
        bottom: 0;
        left: 0;
        background-color: white;
      }

      .notif-progress::before{
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        height: 100%;
        width: 100%;
        background-color: rgb(37, 176, 125);
      }

      .notif-progress.active:before{
        animation: progress 3s linear forwards;
      }

    
    }

    @keyframes progress {
        100%{
          right: 100%;
        }
      }

  </style>
</head>

<body>
  <div class="notification">
    <div class="icon">
      <i class="fa-solid fa-check"></i>
    </div>
    <div class="notif-message">
      <span class="title">
        Success
      </span>
      <br>
      <span class="message">
        Logged In successfully!
      </span>
    </div>
        <div class="notif-progress"></div>
  </div>
</body>
</html>