// Public functions definition
function showDeleteCrop() {
  $(".dcOverlay").addClass("active");
  $(".delete_crop").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideDeleteCrop() {
  $(".dcOverlay").removeClass("active");
  $(".delete_crop").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function showDeleteLand() {
  $(".dcOverlay").addClass("active");
  $(".delete_land").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideDeleteLand() {
  $(".dcOverlay").removeClass("active");
  $(".delete_land").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function showDeleteCropland() {
  $(".dcOverlay").addClass("active");
  $(".delete_cropland").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideDeleteCropland() {
  $(".dcOverlay").removeClass("active");
  $(".delete_cropland").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function showHarvSales() {
  $(".dcOverlay").addClass("active");
  $(".harvest_sales").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideHarvSales() {
  $(".dcOverlay").removeClass("active");
  $(".harvest_sales").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function fetchLandData() {
  $.ajax({
    url: "crops-server.php?action=fetchLandData",
    type: "POST",
    dataType: "json",
    success: function(response) {
      var data = response.data;

      $('.landsTB tbody').empty();
        $.each(data, function(index, value) {
          var haveCrop = '<td>View Crops...<i class="fa-regular fa-eye openFL" id="openFL"></i></td>';
        if (value.have_crop === "None") {
          haveCrop = '<button id="addCropLand1" class="addCropLand animated infinite pulse">Add Crops</button>';
        } else {
          haveCrop = 'View Crops...<i class="fa-regular fa-eye openFL" id="openFL">';
        }
        var desc = "";
        if(value.land_desc === ""){
          desc = "No description added.";
        }else{
          desc = value.land_desc;
        }
        $('.landsTB tbody').prepend('<tr>' +
          '<td>' + value.land_name + '</td>' +
          '<td>' + desc + '</td>' +
          '<td>' + value.land_area + '&nbspm²</td>' +
          '<td>' + haveCrop + '</td>' +
          "<td><i class='bx bxs-edit editLand'></i><i class='bx bxs-trash deleteLand'></i></td>" +
          '<input type="hidden" class="land_name" value="' + value.land_name + '">' +
          '<input type="hidden" class="delete_landID" value="' + value.land_id + '">' +
          '</tr>');
      });
    }
  });
}


function fetchHarvestData() {
  $.ajax({
    url: "crops-server.php?action=fetchHarvestData",
    type: "POST",
    dataType: "json",
    success: function(response) {
      var data = response.data;
      $('.harvestTB tbody').empty();
        $.each(data, function(index, value) {
       
        sold = '<button class="harvest-notsold harv">Mark as Sold</button>';
        var desc = "";
        if(value.land_desc === ""){
          desc = "No description added.";
        }else{
          desc = value.land_desc;
        }
        $('.harvestTB tbody').prepend('<tr>' +
          '<td>' + value.land_name + '</td>' +
          '<td>' + value.crop_name + '</td>' +
          '<td>' + value.date_harvested + '</td>' +
          '<td>' + value.total_harvest + '&nbspkg</td>' +
          '<td>' + sold + '</td>' +
          '<input type="hidden" class="harvestID" value="' + value.harvest_id + '">' +
          '<input type="hidden" class="harvestName" value="' + value.crop_name + '">' +
          '<input type="hidden" class="crop_price" value="' + value.crop_price + '">' +
          '</tr>');
      });
    }
  });
}

function backFL() {
  $(".crops-land").css("display", "none");
  $(".crops-body").css("display", "flex");
}


function fetchCropData() {
  $.ajax({
    url: "crops-server.php?action=fetchCropData",
    type: "POST",
    dataType: "json",
    success: function(response) {
      fetchLandData();
      var data = response.data;
      var ulElement = $('#crop_slider');

      ulElement.find('li:contains("Class")').remove();
      
      $('.cropContainer').empty(); 
      
      $.each(data, function(index, value) {
        var cropCard = $('<div>', {class: 'crop-card', 'data-btn': value.crop_class});
        var cropPicture = $('<div>', {class: 'crop-picture'}).appendTo(cropCard);
        var existingLiElement = ulElement.find('li button[data-btn="' + value.crop_class + '"]').closest('li');
        var cropImage = value.crop_image;
        
        $.ajax({
          url: './uploads/' + cropImage,
          type: 'HEAD',
          success: function() {
            $('<img>', {src: './uploads/' + cropImage, alt: 'crop image', class: 'my-crop-image'}).appendTo(cropPicture);
          },
          error: function() {
            $('<img>', {src: cropImage, alt: 'crop image', class: 'my-crop-image'}).appendTo(cropPicture);
            console.log('The crop_image file does not exist:', cropImage);
          }
        });
        
        var cropDesc = $('<div>', {class: 'crop-desc'}).appendTo(cropCard);
        $('<h3>', {class: 'crop-name'}).html(value.crop_name + "<div class='CA'><i class='fa-solid fa-pen editCrop'></i><i class='fa-solid fa-trash deleteCrop'></div>").appendTo(cropDesc);
        $('<input>', {class: 'cropID', type: 'hidden', value: value.crop_id}).appendTo(cropDesc);
        $('<input>', {class: 'cropImage', type: 'hidden', type: 'hidden', value: cropImage}).appendTo(cropDesc);
        if (value.crop_class) {
          $('<small>').text('(Class ' + value.crop_class + ')').appendTo(cropDesc);
        }

        $('<p>', {class: 'crop-text'}).text(value.crop_desc).appendTo(cropDesc);
        $('.cropContainer').prepend(cropCard);
        if (existingLiElement.length === 0 && value.crop_class) {
          $('<li>').append($('<button>', {type: 'button', class: '', 'data-btn': value.crop_class}).text('Class ' + value.crop_class)).appendTo(ulElement);
        }
      });
    }
  });
}

function fetchCropLandData(id) {
  $.ajax({
    url: "crops-server.php?action=fetchCropLandData",
    type: "POST",
    dataType: "json",
    data: { land_id: id },
    success: function(response) {
      var data = response.data;
        $('.crops-land .CropLandTB tbody').empty();
        $.each(data, function(index, value) {
          $('#addCropLand').append($('<input>', {class: 'landAydi', type: 'hidden', value: value.land_id}));
          var harvestBTN = "--Set Date--";
          var editCropLand = "<i class='bx bxs-edit setLandDate' style='margin-right: 0.3rem;'></i>";
          var deleteCropLand = "<i class='bx bxs-trash deleteCropLand'></i>";
          var harvestDate = value.harvest_date;
          var currentDate = new Date();
          var dateBTN = '';

          var givenMonth = new Date(harvestDate).getMonth();
          var givenYear = new Date(harvestDate).getFullYear();

          var currentMonth = currentDate.getMonth();
          var currentYear = currentDate.getFullYear();

          if (givenMonth === currentMonth && givenYear === currentYear) {
            console.log("The given date represents the current month and year.");
            dateBTN = "<button class='harvest animated infinite pulse' id='toHarvConf'>Harvest</button>";
          } else {
            console.log("The given date does not represent the current month and year.");
            dateBTN = "<button class='notharvest'>Harvest</button>";
          }
        $('.CropLandTB tbody').prepend('<tr>' +
          '<td>' + value.crop_name + '</td>' +
          '<td>' + (value.crop_class ? value.crop_class : 'None') + '</td>' +
          '<td>' + (value.plant_date ? value.plant_date : harvestBTN) + '</td>' +
          '<td>' + (value.harvest_date ? value.harvest_date : harvestBTN) + '</td>' +
          '<td>' + value.land_area + '</td>' +
          '<td>' + value.crop_price + '</td>' +
          '<td>' + editCropLand+' ' + deleteCropLand + '</td>' +
          '<td>' + dateBTN + '</td>' +
          '<input type="hidden" class="landID" value="' + value.land_id + '">' +
          '<input type="hidden" class="cropID" value="' + value.crop_id + '">' +
          '<input type="hidden" class="cropName" value="' + value.crop_name + '">' +
          '<input type="hidden" class="landName" value="' + value.land_name + '">' +
          '<input type="hidden" class="cropPrice" value="' + value.crop_price + '">' +
          '</tr>');
      $('.crops-land .landName').html(value.land_name);
      });
    }
  });
}



$(document).ready(function() {

  
  $('.crop2').click(function() {
    $(".harvests-body").css("display", "flex");
    $(".crops-body").css("display", "none");
    $(".crops-land").css("display", "none");
    $(".crop2").addClass("on");
    $(".crop1").removeClass("on");
  });
  
  $('.crop1').click(function() {
    $(".crops-body").css("display", "flex");
    $(".harvests-body").css("display", "none");
    $(".crops-land").css("display", "none");
    $(".crop2").removeClass("on");
    $(".crop1").addClass("on");
  });
});





// For Crops
$(document).ready(function() {
  
  fetchCropData();
  fetchLandData();
  $('.CropLandForm .form-group:eq(2)').empty();

  function showCropForm() {
    $(".formOverlay").addClass("active");
    $(".CropForm").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideCropForm() {
    $(".formOverlay").removeClass("active");
    $(".CropForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  
  $(".addCrop").click(function(e) {
    e.stopPropagation();
    $('.CropForm input[type="text"], .CropForm input[type="hidden"], .CropForm input[type="number"], .CropForm textarea, .CropForm select').val('');
    $(".preview_img").attr("src", './assets/LOGO.png')
    $(".ACM-header").html("<i class='fa-solid fa-circle-plus'></i>ADD CROP");
    $('.ACM-actions .submit').text('Add');
    $('.ACM-actions .submit').attr('id', 'addCrop');
    showCropForm();
  });

  
  $(".ACM-actions .cancel").click(function(e) {
    e.stopPropagation();
    hideCropForm();
  });

  $(document).on({
    mouseenter: function() {
        $(this).removeClass('animated infinite pulse');
    },
    mouseleave: function() {
        $(this).addClass('animated infinite pulse');
    }
  }, '.addLandCrop');

  $("input.image").change(function() {
    var file = this.files[0];
    if (file) {
      var url = URL.createObjectURL(file);
      $(".preview_img").attr("src", url);
    }
  });

  $(document).on("click", ".crop-slider ul button", function(e) {
    const btns = $(".crop-slider ul button");
    const cards = $(".crop-card");

    $(".active").removeClass("active");
    $(e.target).addClass("active");
  
    cards.each((index, card) => {
      $(card).removeClass("expand")
      $(card).addClass("shrink");
  
      if ($(card).data("btn") === $(e.target).data("btn") || $(e.target).data("btn") === "all") {
        $(card).removeClass("shrink")
        $(card).addClass("expand");
      }
    });
  });
  

  $(document).on("click", ".deleteCrop", function() {
    var id = $(this).closest(".crop-desc").find(".cropID").val();
    var image = $(this).closest(".crop-desc").find(".cropImage").val();
    var cropName = $(this).closest(".crop-name").text();
    handleDeleteCrop(id, image, cropName);
  });


  function handleDeleteCrop(id, image, cropName) {
    $('.delete_crop .deleteBody').html('Do you really want to delete <strong>' + cropName + '</strong> from Crops?');
    $(".delete_crop .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE CROP");
    showDeleteCrop();
  
    $('.delete_crop #cancl_delete').click(function() {
      id  = "";
      image  = "";
      console.log(id);
      hideDeleteCrop();
    });
  
    $('.delete_crop #conf_delete').click(function() {
      $(this).unbind('click');
      console.log(id);
      $.ajax({
        url: "crops-server.php?action=deleteCrop",
        type: "POST",
        dataType: "json",
        data: {
          id,
          image
        },
        success: function(response) {
          if(response.statusCode == 200) {
            fetchLandData();
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteCrop();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchCropData();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    });
  }

  $(document).on("click", ".harv", function() {
    var id = $(this).closest("tr").find(".harvestID").val();
    var cropName = $(this).closest("tr").find(".harvestName").val();
    var cropPrice = $(this).closest("tr").find(".crop_price").val();
    handleHarvest(id, cropName, cropPrice);
  });


  function handleHarvest(id, cropName, cropPrice) {
    $('.harvest_sales .deleteBody').html(' Mark Harvest \'<strong>' + cropName + '</strong> as sold?');
    $(".harvest_sales .ACM-header").html("<i class='fa-solid fa-hand-holding-dollar'></i>SELL HARVEST");
    showHarvSales();
  
    $('.harvest_sales #cancl_delete').click(function() {
      id  = "";
      cropName  = "";
      cropPrice  = "";
      hideHarvSales();
    });
  
    $('.harvest_sales #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "crops-server.php?action=harvestSales",
        type: "POST",
        dataType: "json",
        data: {
          id,
          cropPrice
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            hideHarvSales();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchHarvestData();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    });
  }


  $(document).on("click", ".editCrop", function() {
    var id = $(this).closest(".crop-desc").find(".cropID").val();
    $('.ACM-actions .submit').text('Save');
    $('.ACM-actions .submit').attr('id', 'editCrop');
    $.ajax({
      url: "crops-server.php?action=fetchSingleCrop",
      type: "POST",
      dataType: "json",
      data: {
        id: id
      },
      success: function(response) {
        var data = response.data;
        $(".CropForm input[name='crop_id']").val(data.crop_id);
        $(".CropForm input[name='crop_name']").val(data.crop_name);
        $(".CropForm input[name='crop_price']").val(data.crop_price);
        $(".CropForm textarea[name='crop_desc']").val(data.crop_desc);
        $(".CropForm select[name='crop_class']").val(data.crop_class);
        $(".CropForm .preview_img").attr("src", "uploads/" + data.crop_image + "");
        $(".CropForm #image_old").val(data.crop_image);
        $(".ACM-header").html("<i class='fa-solid fa-pen-to-square'></i>EDIT CROP");
        showCropForm();
      }
    });
  });


  $("#CropForm").on("submit", function(e) {
    var url = "";
    if ($(".ACM-actions .submit").prop("id") === "editCrop") {
      url = "crops-server.php?action=editCrop";
    } else if ($(".ACM-actions .submit").prop("id") === "addCrop") {
      url = "crops-server.php?action=insertCrop";
    }  
    e.preventDefault();
    var defImage = "./assets/LOGO.png";
    $.ajax({
      url: url,
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $('.notification .message').empty().text(response.message);
          console.log(response.message);
          hideCropForm();
          $('#CropForm input, #CropForm textarea, #CropForm select').val('');
          $('.preview_img').attr('src', defImage);
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchCropData();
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

// for Lands
$(document).ready(function() {

  fetchLandData();
  fetchCropData();

  function showLandForm() {
    $(".formOverlay").addClass("active");
    $(".LandForm").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideLandForm() {
    $(".formOverlay").removeClass("active");
    $(".LandForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  function showCLForm() {
    $(".formOverlay").addClass("active");
    $(".CropLandForm").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideCLForm() {
    $(".formOverlay").removeClass("active");
    $(".CropLandForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $(".addLand").click(function(e) {
    e.stopPropagation();
    $('.LandForm input[type="text"], .LandForm input[type="hidden"], .LandForm input[type="number"], .LandForm textarea').val('');
    $(".LCM-header").html("<i class='fa-solid fa-circle-plus'></i>ADD LAND");
    $('.LCM-actions .submit').text('Add');
    $('.LCM-actions .submit').attr('id', 'addLand');
    showLandForm();
  });

  $(".LCM-actions .cancel").click(function(e) {
    e.stopPropagation();
    hideLandForm();
  });



  $(document).on("click", ".addCropLand", function() {
    var id = "";
    var ajaxUrl = "";
    console.log("dineeee");

    if ($(this).attr("id") === "addCropLand1") {
      ajaxUrl = "crops-server.php?action=fetchCropData";
      id = $(this).closest("tr").find(".delete_landID").val();
    } else if ($(this).attr("id") === "addCropLand") {
      ajaxUrl = "crops-server.php?action=fetchNotAddedCrops";
      id = $(".crops-land #addCropLand input.landAydi").val();
    }
    console.log(id);
  
    $.ajax({
      url: "crops-server.php?action=fetchSingleLand",
      type: "POST",
      dataType: "json",
      data: {
        id: id
      },
      success: function(response) {
        var data = response.data;
        $(".CropLandForm .CL-header span").html(data.land_name);
        $(".CropLandForm input[name='land_id']").val(data.land_id);
        $(".CropLandForm input[name='land_name']").val(data.land_name);
        $(".CropLandForm input[name='land_area']").val(data.land_area);
        console.log("dineeee2");
        
  
        $.ajax({
          url: ajaxUrl,
          type: "POST",
          dataType: "json",
          data: { 
            land_id: id 
          },
          success: function(response) {
            var data = response.data;
            console.log("dineeee3");
            var mainCon = $('.CropLandForm .form-group:eq(2)');
            cropsSelect = $('.CropLandForm #crops_add');
            var labelE = '<label for="crops_add">Select Crops to be added</label>';
            var cropsCon = '<div class="cropsCon"><h5>Farmspace allocation (m²)</h5><br></div>';
            var hiddenSelectCon = '<select id="hiddenSelect" name="crops_addArea[]" multiple style="display: none;"></select>';
            mainCon.append(labelE);
            mainCon.append(hiddenSelectCon);
            console.log('hanggang dito ba')

            var newCropsSelect = $('<select name="crops_add[]" multiple id="crops_add"></select>');
  
            $.each(data, function(index, value) {
              var text = value.crop_name;
            if (value.crop_class && value.crop_class !== "None") {
              text += " (Class " + value.crop_class + ")";
            }

            newCropsSelect.append($('<option>', {value: value.crop_id, text: text}));
            });
            var eto = newCropsSelect.val();
            console.log(eto);
            mainCon.find('label').after(newCropsSelect);
            mainCon.append(cropsCon);
  
            new MultiSelectTag('crops_add', {
              rounded: true,
              shadow: true,
              placeholder: 'Search Crops',
              tagColor: {
                textColor: '#327b2c',
                borderColor: '#92e681',
                bgColor: '#eaffe6',
              },
              onChange: function(values) {
                console.log(values);
                var cropsConContainer = $('.cropsCon');
                cropsConContainer.find('.numberInputsContainer').remove();
                cropsConContainer.contents().not('h5').remove();
              
                var numberInputsContainer = $('<div class="numberInputsContainer"></div>');
                var crops_addArea = [];
                var hiddenSelect = $('.CropLandForm #hiddenSelect');

                values.forEach(function(value) {
                  var label = '<label for="' + value.value + '">' + value.label + '</label>';
                  var input = '<input type="number" name="crops_addArea[' + value.value + ']" id="' + value.value + '" style="margin-bottom: 0.3rem;" />';
                  numberInputsContainer.append(label);
                  numberInputsContainer.append(input);

                  crops_addArea[value.value] = $('#' + value.value).val();

                  hiddenSelect.append($('<option>', {value: value.value, text: crops_addArea[value.value]}));
                });
              
                cropsConContainer.append(numberInputsContainer);
                var eto1 = hiddenSelect.val();
                console.log(eto1);

                if (eto1.length === 0) {
                  values.forEach(function(value) {
                    eto1[value.value] = $('#' + value.value).val() || "undefined";
                  });
                }
              }
            });
          }
        });
        showCLForm();
        $("#CropLandForm").on("submit", function(e) {
          setTimeout(() => {
            fetchCropLandData(id);
          }, 500);
        });
      }
    });

    $(document).on("click", ".CL-actions .cancel", function() {
      $('.CropLandForm .form-group:eq(2)').empty();
      hideCLForm();
    });
  });



  $("#CropLandForm").on("submit", function(e) {
    e.preventDefault();
    $.ajax({
      url: "crops-server.php?action=insertCropLand",
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        fetchLandData();
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $('.notification .message').empty().text(response.message);
          console.log(response.message);
          hideCLForm();
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            $('.CropLandForm .form-group:eq(2)').empty();
            fetchLandData();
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

  


  $(document).on("click", ".editLand", function() {
    var id = $(this).closest("tr").find(".delete_landID").val();
    $('.LCM-actions .submit').text('Save');
    $('.LCM-actions .submit').attr('id', 'editLand');
    $.ajax({
      url: "crops-server.php?action=fetchSingleLand",
      type: "POST",
      dataType: "json",
      data: {
        id: id
      },
      success: function(response) {
        var data = response.data;
        $(".LandForm input[name='land_id']").val(data.land_id);
        $(".LandForm input[name='land_name']").val(data.land_name);
        $(".LandForm input[name='land_area']").val(data.land_area);
        $(".LandForm textarea[name='land_desc']").val(data.land_desc);
        $(".LCM-header").html("<i class='fa-solid fa-pen-to-square'></i>EDIT LAND");
        showLandForm();
      }
    });
  });


  $(document).on("click", ".deleteLand", function() {
    var id = $(this).closest("tr").find(".delete_landID").val();
    console.log(id)
    var landName = $(this).closest("tr").find(".land_name").val();
    handleDeleteLand(id, landName);
  });

  function handleDeleteLand(id, landName) {
    $('.delete_land .deleteBody').html('Do you really want to delete <strong>' + landName + '</strong> from Lands?');
    $(".delete_land .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE LAND");
    showDeleteLand();
  
    $('.delete_land #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      console.log(id);
      hideDeleteLand();
    });
  
    $('.delete_land #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "crops-server.php?action=deleteLand",
        type: "POST",
        dataType: "json",
        data: {
          id:id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteLand();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchLandData();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }


  $("#LandForm").on("submit", function(e) {
    var url = "";
    if ($(".LCM-actions .submit").prop("id") === "editLand") {
      url = "crops-server.php?action=editLand";
    } else if ($(".LCM-actions .submit").prop("id") === "addLand") {
      url = "crops-server.php?action=insertLand";
    }  
    e.preventDefault();
    console.log("gumana naman yung submission Land")
    console.log(url)
    $.ajax({
      url: url,
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $('.notification .message').empty().text(response.message);
          console.log(response.message);
          hideLandForm();
          $('#LandForm input, #LandForm textarea').val('');
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchLandData();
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

// For cropland

$(document).ready(function() {

  fetchHarvestData();
  fetchLandData()
  var notif_count = 0;

  $(document).on('click', '.openFL', function() {
    var land_id = $(this).closest("tr").find(".delete_landID").val();
    $(".crops-land").css("display", "block");
    $(".crops-body").css("display", "none");
    fetchCropLandData(land_id);
  });

  $(document).on('click', '#backFL', function() {
    backFL();
    fetchLandData();
  });

  
  $('.crop2').click(function() {
    $(".harvests-body").css("display", "flex");
    $(".crops-body").css("display", "none");
    $(".crops-land").css("display", "none");
    $(".crop2").addClass("on");
    $(".crop1").removeClass("on");
    notif_count = 0;
    $('.harvest_notif').removeClass('active');
  });
  
  $('.crop1').click(function() {
    $(".crops-body").css("display", "flex");
    $(".harvests-body").css("display", "none");
    $(".crops-land").css("display", "none");
    $(".crop2").removeClass("on");
    $(".crop1").addClass("on");
    fetchLandData();
  });
  
 


  
  $("#toHarvest").on("submit", function(e) {
    var land_id = $(".toHarvest #land_id").val();
    var crop_id = $(".toHarvest #crop_id").val();
    e.preventDefault();
    console.log(land_id, crop_id)
    $.ajax({
      url: "crops-server.php?action=UpdateSingleCropLand",
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $('.notification .message').empty().text(response.message);
          console.log(response.message);
          hidetoHarvest();
          $('#LandForm input, #LandForm textarea').val('');
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchCropLandData(land_id);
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



  $(document).on('click', '.setLandDate', function() {
    var land_id = $(this).closest("tr").find(".landID").val();
    var crop_id = $(this).closest("tr").find(".cropID").val();
    console.log(land_id, crop_id);
    $.ajax({
      url: "crops-server.php?action=fetchSingleCropLand",
      type: "POST",
      dataType: "json",
      data: {
        land_id: land_id,
        crop_id: crop_id
      },
      success: function(response) {
        var data = response.data[0];
        var crop = data.crop_name;
        if (data.crop_class && data.crop_class !== "None") {
          crop += " (Class " + data.crop_class + ")";
        }
        $('.toHarvest .CL-header').html("<i class='bx bxs-edit-alt'></i><span>"+ crop +"</span>AT: <span>"+ data.land_name +"</span>");
        $(".toHarvest input[name='land_id']").val(data.land_id);
        $(".toHarvest input[name='crop_id']").val(data.crop_id);
        $(".toHarvest input[name='def_area']").val(data.newland_area);
        $(".toHarvest input[name='land_area']").val(data.land_area);
        $(".toHarvest input[name='newland_area']").val(data.newland_area);
        $(".toHarvest input[name='plant_date']").val(data.plant_date);
        $(".toHarvest input[name='harvest_date']").val(data.harvest_date);
        $(".toHarvest input[name='price_kg']").val(data.crop_price);
        showtoHarvest();
      }
    });
  });

  $(document).on("click", ".deleteCropLand", function() {
    var land_id = $(this).closest("tr").find(".landID").val();
    var crop_id = $(this).closest("tr").find(".cropID").val();
    var crop_name = $(this).closest("tr").find(".cropName").val();
    var land_name = $(this).closest("tr").find(".landName").val();
    console.log(crop_id);
    handleDeleteCropLand(crop_id, land_id, crop_name, land_name);
  });


  function handleDeleteCropLand(crop_id, land_id, crop_name, land_name) {
    $('.delete_cropland .deleteBody').html('Do you really want to delete <strong>' + crop_name + '</strong> from '+ land_name +'?');
    $(".delete_cropland .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE CROP");
    showDeleteCropland();

    $('.delete_cropland #cancl_delete').click(function() {
      $(this).unbind('click');
      crop_id  = "";
      land_id  = "";
      hideDeleteCropland();
    });
  
    $('.delete_cropland #conf_delete').click(function() {
      $(this).unbind('click');
      console.log(crop_id)
      $.ajax({
        url: "crops-server.php?action=deleteCropLand",
        type: "POST",
        dataType: "json",
        data: {
          crop_id,
          land_id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            fetchCropLandData(land_id);
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteCropland();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchLandData();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    });
  }

  $(document).on('click', '.toHarvest .cancel', function() {
    hidetoHarvest();
  });


  $(document).on('click', '#cancl_harvest', function() {
    hideConfHarvest();
  });

  $(document).on('click', '#toHarvConf', function() {
    var crop_name = $(this).closest('tr').find('.cropName').val();
    var land_name = $(this).closest('tr').find('.landName').val();
    var crop_id = $(this).closest('tr').find('.cropID').val();
    var land_id = $(this).closest('tr').find('.landID').val();
    var crop_price = $(this).closest('tr').find('.cropPrice').val();
    console.log(crop_price)
    console.log(crop_name, land_name, crop_id, land_id);
    $(".harvest_conf .ACM-header").html('<i class="fa-solid fa-warehouse"></i>Harvest <span>'+ crop_name +'</span> at: <span>'+ land_name +'</span>');
    $("#harvestCONF input#land_id").val(land_id);
    $("#harvestCONF input#crop_id").val(crop_id);
    $("#harvestCONF input#crop_name").val(crop_name);
    $("#harvestCONF input#land_name").val(land_name);
    $("#harvestCONF input#crop_price").val(crop_price);
    showConfHarvest();
    $("#harvestCONF input#harvested_kg").focus();
  });
  
$("#harvestCONF").on("submit", function(e) {
  e.preventDefault();
  var land_id = $("#harvestCONF input#land_id").val();
  $.ajax({
    url: "crops-server.php?action=harvestCrop",
    type: "POST",
    data: new FormData(this),
    contentType: false,
    cache: false,
    processData: false,
    success: function(response) {
      var response = JSON.parse(response);
      if (response.statusCode == 200) {
        $("#harvestCONF #harvested_kg").val('');
        $("#harvestCONF #total_expense").val('');
        notif_count++;
        $('.harvest_notif').html(notif_count);
        $('.harvest_notif').addClass('active');
        $('.notification .message').empty().text(response.message);
        hideConfHarvest();
        $(".notification").addClass("active")
        $(".notif-progress").addClass("active");
        setTimeout(() => {
          $(".notification").removeClass("active")
          setTimeout(() => {
            $(".notif-progress").removeClass("active");
          }, 2000);
        }, 3000);
        setTimeout(() => {
          fetchCropLandData(land_id);
          fetchHarvestData();
          fetchLandData();
          console.log("abot dito naman e")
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


  function showtoHarvest() {
    $(".formOverlay").addClass("active");
    $(".toHarvest").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hidetoHarvest() {
    $(".formOverlay").removeClass("active");
    $(".toHarvest").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  function showConfHarvest() {
    $(".formOverlay").addClass("active");
    $(".harvest_conf").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideConfHarvest() {
    $(".formOverlay").removeClass("active");
    $(".harvest_conf").removeClass("show");
    $("body").css('overflow', 'auto');
  }


});

$(document).ready(function() {
  $(document).on('mouseenter', '.landsTB .addCropLand', function() {
    $(this).removeClass('animated infinite pulse');
  });

  $(document).on('mouseleave', '.landsTB .addCropLand', function() {
    $(this).addClass('animated infinite pulse');
  });
});

$(document).ready(function() {
  var tableOffset = $("table").offset().top;

  $(window).scroll(function() {
    var scrollPos = $(window).scrollTop();

    if (scrollPos >= tableOffset) {
      $("thead").addClass("sticky");
    } else {
      $("thead").removeClass("sticky");
    }
  });
});

flatpickr("#harvest_date", {});
flatpickr("#plant_date", {});
