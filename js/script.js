let darkMode = localStorage.getItem("darkMode");
let isSidebarClosed = localStorage.getItem("isSidebarClosed");


const body = document.querySelector("body"),
        sidebar = body.querySelector(".sidebar"),
        toggle = body.querySelector(".close-icon"),
        lighting = body.querySelector(".link-mode"),
        textMode = body.querySelector(".text-mode");


checkSidebar();
checkMode();

function checkMode(){
  if (darkMode == "enabled"){
    body.classList.add("dark");
    textMode.innerText = "Dark Mode";
  }
}

function checkSidebar(){
  if (isSidebarClosed == "true"){
    sidebar.classList.add("close");
  }
}

lighting.addEventListener("click", () => {
  darkMode = localStorage.getItem("darkMode");
  
  if(darkMode == "null"){
    body.classList.add("dark");
    darkMode = localStorage.setItem("darkMode", "enabled");
  }else{
    body.classList.remove("dark");
    darkMode = localStorage.setItem("darkMode", null);
  };
  
  if (body.classList.contains("dark")){
    textMode.innerText = "Dark Mode";
  }else{
    textMode.innerText = "Light Mode";
  }
});

toggle.addEventListener("click", () => {
  sidebar.classList.toggle("close");


  isSidebarClosed = localStorage.getItem("isSidebarClosed");

  if(isSidebarClosed == "false"){
    sidebar.classList.add("close");
    isSidebarClosed = localStorage.setItem("isSidebarClosed", "true");
    console.log(isSidebarClosed);
  }else{
    sidebar.classList.remove("close");
    isSidebarClosed = localStorage.setItem("isSidebarClosed", "false");
    console.log(isSidebarClosed);
  };
});

function fetchUser(){
  $.ajax({
    url: "functions.php?action=fetchUser",
    type: "POST",
    dataType: "json",
    success: function(response) {
      var data = response.data;
      $('.form-div').css('display', 'block');
      $(".form-div input[name='user-nickname']").val(data.nickname);
      $(".pic-div .user_preview_img").attr("src", "uploads/" + data.user_pic);
      $(".form-div #user_image_old").val(data.user_pic);
      $(".form-div #user_id").val(data.user_id);
      $("#nickname-prev").html(data.nickname);
      $("#nickname-prev2").html(data.nickname + '<i class="fa-solid fa-caret-down" id="user_opt"></i>');
      $("#mainpic-prev").attr("src", "uploads/" + data.user_pic);
      $(".user-edit").removeClass('show');
      $(".formOverlay").removeClass("active");
      $("body").css('overflow', 'auto');
      }
  });
}

function fetchRegs(){
  $.ajax({
    url: "functions.php?action=fetchRegs",
    type: "POST",
    dataType: "json",
    success: function(response) {
      var data = response.data;
      $('table.register tbody').empty();
      $.each(data, function(index, value) {
        var regActions = `<i class="fa-solid fa-circle-check acceptReg"></i><i class="fa-solid fa-ban declineReg"></i>`;
       
        $('.register tbody').prepend('<tr>' +
          '<td>' + value.email + '</td>' +
          '<td>' + regActions + '</td>' +
          '<input type="hidden" class="reg_id" value="' + value.reg_id + '">' +
          '<input type="hidden" class="reg_status" value="' + value.status + '">' +
          '</tr>');
      });
      }
  });
}

function weather() {
  $.ajax({
    url: 'https://api.openweathermap.org/data/2.5/forecast?q=nasugbu&appid=d54773a0dc9b50824978d8600b85b95e',
    method: 'GET',
    success: function(response) {
      var currentDate = new Date();
      var nextFourDays = new Date();
      nextFourDays.setDate(currentDate.getDate() + 4);

      var weatherDataFourDays = [];
      var weatherDataCelsius = [];

      for (var i = 0; i < response.list.length; i++) {
        var weatherData = response.list[i];
        var weatherDate = new Date(weatherData.dt_txt);

        if (weatherDate >= currentDate && weatherDate <= nextFourDays) {
          var temperatureKelvin = weatherData.main.temp;
          var temperatureCelsius = temperatureKelvin - 273.15;

          var dayNumber = weatherDataFourDays.length + 1;
          var keyDate = 'day' + dayNumber + '_date';
          var keyTemperature = 'day' + dayNumber + '_temperature';

          weatherDataFourDays.push({ [keyDate]: weatherData.dt_txt, [keyTemperature]: temperatureCelsius.toFixed(2) });
          weatherDataCelsius.push(temperatureCelsius);
        }
      }

      console.log(weatherDataFourDays);
      console.log(weatherDataCelsius);
    },
    error: function(xhr, status, error) {
      // Handle the error if the AJAX request fails
      console.log('Error:', status, error);
    }
  });
}


$(document).ready(function() {

  fetchUser();
  fetchRegs();
  fetchTask()
  weather();

  $(document).on("click", "#user_opt", function() {
    $('.user-tool').addClass('show');
  });

  $(document).on("mouseup", function(e) {
    var tooltip = $('.user-tool');
    if (!tooltip.is(e.target) && tooltip.has(e.target).length === 0) {
      tooltip.removeClass('show');
    }
  });

  $("#editUserPic").on("click", function() {
    $("#user_pic").click();
  });

  $("#user_edit").on("click", function() {
    $(".form-div").css('display', 'block');
    $(".user-tool").removeClass('show');
    $(".formOverlay").addClass("active");
    $("body").css('overflow', 'hidden');
    $(".user-edit").addClass('show');
  });

  $("#user_register").on("click", function() {
    fetchRegs();
    $(".form-div").css('display', 'none');
    $(".user-tool").removeClass('show');
    $(".formOverlay").addClass("active");
    $("body").css('overflow', 'hidden');
    $(".user-edit").addClass('show');
    $('.reg-div').css('display', 'block');
    $('.user_back').css('display', 'block');
  });

  $(".form-div .cancel").on("click", function() {
    $('.user-edit').removeClass('show');
    $("body").css('overflow', 'auto');
    $(".formOverlay").removeClass("active");
    $('.form-div').css('display', 'none');
    setTimeout(() => {
      $('.user-tool').addClass('show');
    }, 100);
  });

  $(".user_back").on("click", function() {
    $('.user-edit').removeClass('show');
    $("body").css('overflow', 'auto');
    $(".formOverlay").removeClass("active");
    $('.reg-div').css('display', 'none');
    $('.user_back').css('display', 'none');
    setTimeout(() => {
      $('.user-tool').addClass('show');
    }, 100);
  });

  $("input#user_pic").change(function() {
    var file = this.files[0];
    if (file) {
      var url = URL.createObjectURL(file);
      $(".user_preview_img").attr("src", url);
    }
  });

  $("#userForm").on("submit", function(e) {
    e.preventDefault();
    $.ajax({
      url: "functions.php?action=updateUser",
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $('.notification .message').empty().text(response.message);
          $('#userForm')[0].reset();
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchUser();
          }, 500);
        } else if(response.statusCode == 500) {
          console.log("500!!");
          console.log(response.message);
        } else if(response.statusCode == 400) {
          console.log("400!!");
          console.log(response.message);
        }
      }
    });
  });

  function showAcceptReg() {
    $(".dcOverlay").addClass("active");
    $(".accept-reg").addClass("show");
    $(document.body).css('overflow', 'hidden');    
  }
  
  function hideAcceptReg() {
    $(".dcOverlay").removeClass("active");
    $(".accept-reg").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }

  $(document).on("click", ".acceptReg", function() {
    var id = $(this).closest("tr").find(".reg_id").val();
    showAcceptReg();
    handleAcceptReg(id);
    console.log(id);
  });

  function handleAcceptReg(id) {
    $('.accept-reg .deleteBody').html('Permit this register?');
    $(".accept-reg .ACM-header").html("<i class='fa-solid fa-circle-check'></i>ACCEPT REGISTER");
    showAcceptReg();
  
    $('.accept-reg #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      console.log(id);
      hideAcceptReg();
    });
  
    $('.accept-reg #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "functions.php?action=AcceptReg",
        type: "POST",
        dataType: "json",
        data: {
          id:id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            hideAcceptReg();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchRegs();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }

});


function fetchTask() {
  $.ajax({
    url: "tasks-server.php?action=fetchTaskData",
    type: "POST",
    dataType: "json",
    success: function(response) {
      $('.rec_activity tbody').empty();
      var data = response.data;
        $.each(data, function(index, value) {
          $('.rec_activity tbody').prepend('<tr>' +
            '<td>' + value.task_title + '</td>' +
            '<td>' + value.task_status + '</td>' +
            '</tr>');
        });
      }
  });
}

