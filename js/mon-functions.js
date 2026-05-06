//Public functions

function fetchSales() {
  $.ajax({
    url: "mon-server.php?action=fetchSales",
    type: "POST",
    dataType: "json",
    success: function(response) {
      $('.salesTB tbody').empty();
      var data = response.data;
        $.each(data, function(index, value) {
          var salesActions = `<i class='bx bxs-edit editSales'></i><i class='bx bxs-trash deleteSales'></i>`;
         
          $('.salesTB tbody').prepend('<tr>' +
            '<td>' + value.land_name + '</td>' +
            '<td>' + value.crop_name + '</td>' +
            '<td>' + value.total_harvest + 'kg</td>' +
            '<td>' + value.date_sold + '</td>' +
            '<td>PHP ' + value.sales_revenue + '.00</td>' +
            '<td class="salesActions">' + salesActions + '</td>' +
            '<input type="hidden" class="sales_id" value="' + value.sales_id + '">' +
            '<input type="hidden" class="total_harvest" value="' + value.total_harvest + '">' +
            '<input type="hidden" class="sales_revenue" value="' + value.sales_revenue + '">' +
            '</tr>');
        });
      }
  });
}

function fetchExpense() {
  $.ajax({
    url: "mon-server.php?action=fetchExpense",
    type: "POST",
    dataType: "json",
    success: function(response) {
      $('.expenseTB tbody').empty();
      var data = response.data;
        $.each(data, function(index, value) {
          var expActions = `<i class='bx bxs-edit editExp'></i><i class='bx bxs-trash deleteExp'></i>`;
         
          $('.expenseTB tbody').prepend('<tr>' +
            '<td>' + value.nature + '</td>' +
            '<td>PHP ' + value.expenditure + '.00</td>' +
            '<td>' + value.date_recorded + '</td>' +
            '<td class="expActions">' + expActions + '</td>' +
            '<input type="hidden" class="expense_id" value="' + value.expense_id + '">' +
            '<input type="hidden" class="expenditure" value="' + value.expenditure + '">' +
            '</tr>');
        });
      }
  });
}



$(document).ready(function() {

  fetchSales();
  fetchExpense();

  $('.mon2').click(function() {
    $(".sales-body").css("display", "none");
    $(".expense-body").css("display", "flex");
    $(".mon2").addClass("on");
    $(".mon1").removeClass("on");
  });
  
  $('.mon1').click(function() {
    $(".sales-body").css("display", "flex");
    $(".expense-body").css("display", "none");
    $(".mon2").removeClass("on");
    $(".mon1").addClass("on");
  });


  function showDeleteSales() {
    $(".dcOverlay").addClass("active");
    $(".delete_sales").addClass("show");
    $(document.body).css('overflow', 'hidden');
  }
  
  function hideDeleteSales() {
    $(".dcOverlay").removeClass("active");
    $(".delete_sales").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }
  
  $(document).on("click", ".deleteSales", function() {
    var id = $(this).closest("tr").find(".sales_id").val();
    handleDeleteSales(id);
  });
  
  function handleDeleteSales(id) {
    $('.delete_sales .deleteBody').html('Do you really want to delete this record from Sales?');
    $(".delete_sales .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE SALES");
    showDeleteSales();
  
    $('.delete_sales #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      console.log(id);
      hideDeleteSales();
    });
  
    $('.delete_sales #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "mon-server.php?action=deleteSales",
        type: "POST",
        dataType: "json",
        data: {
          id:id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteSales();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchSales();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }


  function showDeleteExpense() {
    $(".dcOverlay").addClass("active");
    $(".delete_expense").addClass("show");
    $(document.body).css('overflow', 'hidden');
  }
  
  function hideDeleteExpense() {
    $(".dcOverlay").removeClass("active");
    $(".delete_expense").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }
  
  $(document).on("click", ".deleteExp", function() {
    var id = $(this).closest("tr").find(".expense_id").val();
    handleDeleteExpense(id);
  });
  
  function handleDeleteExpense(id) {
    $('.delete_expense .deleteBody').html('Do you really want to delete this record from Expense?');
    $(".delete_expense .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE EXPENSE");
    showDeleteExpense();
  
    $('.delete_expense #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      console.log(id);
      hideDeleteExpense();
    });
  
    $('.delete_expense #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "mon-server.php?action=deleteExpense",
        type: "POST",
        dataType: "json",
        data: {
          id:id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteExpense();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchExpense();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }

  function showConfSales() {
    $(".formOverlay").addClass("active");
    $(".sales_conf").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideConfSales() {
    $(".formOverlay").removeClass("active");
    $(".sales_conf").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $(document).on('click', '#cancl_sales', function() {
    hideConfSales();
  });

  $(document).on('click', '.editSales', function() {
    var sales_id = $(this).closest('tr').find('.sales_id').val();
    var TH = $(this).closest('tr').find('.total_harvest').val();
    var SR = $(this).closest('tr').find('.sales_revenue').val();
    $(".sales_conf .ACM-header").html('<i class="fa-solid fa-warehouse"></i>Edit Sales');
    $("#salesCONF input#sales_id").val(sales_id);
    $("#salesCONF input#harvested_kg").val(TH);
    $("#salesCONF input#total_sales").val(SR);
    showConfSales();
    $("#salesCONF input#harvested_kg").focus();
  });
  
$("#salesCONF").on("submit", function(e) {
  e.preventDefault();
  var sales_id = $("#salesCONF input#sales_id").val();
  $.ajax({
    url: "mon-server.php?action=editSales",
    type: "POST",
    data: new FormData(this),
    contentType: false,
    cache: false,
    processData: false,
    success: function(response) {
      var response = JSON.parse(response);
      if (response.statusCode == 200) {
        $("#salesCONF #harvested_kg").val('');
        $("#salesCONF #total_sales").val('');
        $('.notification .message').empty().text(response.message);
        hideConfSales();
        $(".notification").addClass("active")
        $(".notif-progress").addClass("active");
        setTimeout(() => {
          $(".notification").removeClass("active")
          setTimeout(() => {
            $(".notif-progress").removeClass("active");
          }, 2000);
        }, 3000);
        setTimeout(() => {
          fetchSales();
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


  function showConfExp() {
    $(".formOverlay").addClass("active");
    $(".expense_conf").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideConfExp() {
    $(".formOverlay").removeClass("active");
    $(".expense_conf").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $(document).on('click', '#cancl_expense', function() {
    hideConfExp();
  });

  $(document).on('click', '.editExp', function() {
    var expense_id = $(this).closest('tr').find('.expense_id').val();
    var TH = $(this).closest('tr').find('.expenditure').val();
    $(".expense_conf .ACM-header").html('<i class="fa-solid fa-warehouse"></i>Edit Expense');
    $("#expenseCONF input#expense_id").val(expense_id);
    $("#expenseCONF input#expenditure").val(TH);
    showConfExp();
    $("#expenseCONF input#expenditure").focus();
  });
  
$("#expenseCONF").on("submit", function(e) {
  e.preventDefault();
  var expense_id = $("#expenseCONF input#expense_id").val();
  $.ajax({
    url: "mon-server.php?action=editExpense",
    type: "POST",
    data: new FormData(this),
    contentType: false,
    cache: false,
    processData: false,
    success: function(response) {
      var response = JSON.parse(response);
      if (response.statusCode == 200) {
        $("#expenseCONF #expenditure").val('');
        $('.notification .message').empty().text(response.message);
        hideConfExp();
        $(".notification").addClass("active")
        $(".notif-progress").addClass("active");
        setTimeout(() => {
          $(".notification").removeClass("active")
          setTimeout(() => {
            $(".notif-progress").removeClass("active");
          }, 2000);
        }, 3000);
        setTimeout(() => {
          fetchExpense();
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

});