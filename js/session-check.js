$(document).ready(function() {
  $.ajax({
      url: 'session-check.php',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
          if(response.status === 'success') {
              console.log('Session is active');
          } else {
              setTimeout(() => {
              console.log('Session is not active, redirecting...');
              $("body").css('overflow', 'hidden');
              $(".blurOverlay").toggleClass("active");
              $(".toLogin.m1").toggleClass("active");
              }, 1500);

              $('#toLoginBtn').click( ()=> {
                $('#login_loader').toggleClass("active");
                setTimeout(() => {
                  window.location.assign("http://localhost/oni%20agrifarm%20prototype/login.php");
                  setTimeout(() => {
                    location.reload();
                  }, 300);
                }, 2500);
              });
          }
      }
  });
});


$(document).ready(function() {
  $('#logout').click(function() {
      $('body').css('overflow', 'hidden');
      $(".blurOverlay").toggleClass("active");
      $("#conf_logout").toggleClass("active");
  });

  $('#logout2').click(function() {
      $('body').css('overflow', 'hidden');
      $(".blurOverlay").toggleClass("active");
      $("#conf_logout").toggleClass("active");
  });


  $('#cancel_logout').click(function() {
      $('#conf_logout').toggleClass("active");
      $("body").css('overflow', 'auto');
      $(".blurOverlay").toggleClass("active");
  });

  $('#confirm_logout').click(function() {
      $.ajax({
          url: 'logout.php',
          type: 'POST',
          success: function(response) {
            $('.three-body.logout').toggleClass('active');
            setTimeout(() => {
              $('#conf_logout').toggleClass("active");
              $("body").css('overflow', 'auto');
              $(".blurOverlay").toggleClass("active");
              window.location.assign("http://localhost/oni%20agrifarm%20prototype/login.php");
              setTimeout(() => {
                location.reload();
              }, 300);
            }, 1500);
          },
          error: function(xhr, status, error) {
              console.error('AJAX Error:', status, error);
          }
      });
  });
});


