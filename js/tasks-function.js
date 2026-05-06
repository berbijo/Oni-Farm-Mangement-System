 // Public functions declaration

 function formatDuration(hours) {
  const days = Math.floor(hours / 24);
  const remainingHours = hours % 24;
  
  let duration = "";
  if (days > 0) {
      duration += `${days} Day${days > 1 ? 's' : ''}`;
  }
  if (days > 0 && remainingHours > 0) {
      duration += " and ";
  }
  if (remainingHours > 0) {
      duration += `${remainingHours} Hour${remainingHours > 1 ? 's' : ''}`;
  }
  
  return duration;
}

function formatDeadline(deadline) {
  const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  
  const [datePart, timePart] = deadline.split(' ');
  const [year, month, day] = datePart.split('-');
  
  const formattedDeadline = `${months[parseInt(month) - 1]} ${parseInt(day)}, ${year}`;
  
  return formattedDeadline;
}

flatpickr("#task_deadline", {
  enableTime: true,
});

function showAccomp() {
  $(".dcOverlay").addClass("active");
  $(".conf_accomp").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideAccomp() {
  $(".dcOverlay").removeClass("active");
  $(".conf_accomp").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function showDelAccomp() {
  $(".dcOverlay").addClass("active");
  $(".delete_accomp").addClass("show");
  $(document.body).css('overflow', 'hidden');
}

function hideDelAccomp() {
  $(".dcOverlay").removeClass("active");
  $(".delete_accomp").removeClass("show");
  $(document.body).css('overflow', 'auto');
}

function showDelCom() {
  $(".formOverlay").addClass("active");
  $(".delCom_conf").addClass("show");
  $("body").css('overflow', 'hidden');
}

function hideDelCom() {
  $(".formOverlay").removeClass("active");
  $(".delCom_conf").removeClass("show");
  $("body").css('overflow', 'auto');
}

function updateTaskStatus(id, status, callback) {
  $.ajax({
    url: "tasks-server.php?action=updateTaskStatus",
    type: "POST",
    dataType: "json",
    data: {
      id: id,
      status: status
    },
    success: function(response) {
      callback(response);
    }
  });
}

function handleDelAccomp() {
  $('.delete_accomp .deleteBody').html('Accomplished tasks are automatically deleted on board.');
  $(".delete_accomp .ACM-header").html("<i class='fa-solid fa-trash'></i>TASK DONE");
  showDelAccomp();

  $('.delete_accomp #conf_delete').click(function() {
    $(this).unbind('click');
    $(this).unbind('click');
    id = "";
    hideDelAccomp();
  })
}



function handleDelCom(id) {
  $(document).on('click', '.delCom_conf #cancl_delete', function() {
    hideDelCom();
    handleDelAccomp(id);
  });
  var delComtask_id = $("#delComCONF input#task_id").val(id);
  console.log(delComtask_id)
  $(".delCom_conf .ACM-header").html('<i class="fa-solid fa-hand-holding-dollar"></i>TASK EXPENSE</span>');
  showDelCom();
  $("#delComCONF input#total_expense").focus();
  $("#delComCONF input#task_id").val(delComtask_id);

  $("#delComCONF").on("submit", function(e) {
    e.preventDefault();
    console.log(delComtask_id)
    $.ajax({
      url: "tasks-server.php?action=delCom",
      type: "POST",
      data: new FormData(this),
      contentType: false,
      cache: false,
      processData: false,
      success: function(response) {
        var response = JSON.parse(response);
        if (response.statusCode == 200) {
          $("#delComCONF #total_expense").val('');
          $('.notification .message').empty().text(response.message);
          hideDelCom();
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          handleDelAccomp(id);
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
}

 function fetchTasks() {
  $('.task-status').children().not('h3').remove();
  $.ajax({
    url: "tasks-server.php?action=fetchTaskData",
    type: "POST",
    dataType: "json",
    success: function(response) {
      var data = response.data;
      console.log(data);

      data.forEach(function(task) {

        var empPics = task.emp_pics.map(function(pic, index) {
          var empName = task.emp_names[index];
          return `<img title="${empName}" src="uploads/${pic}" alt="">`; 
        }).join('');
        var tooltip = '';
        var dragAble = "true";
        var oras = '';
        var timedisplay = '';
        if (task.task_status == 'on going' || task.task_status == 'to do'){
          tooltip = `
          <span class="task-view"><i class="fa-regular fa-eye"></i>View</span>
          <span class="task-edit"><i class="fa-regular fa-pen-to-square"></i>Edit</span>
          <span class="task-delete"><i class="fa-regular fa-trash-can"></i>Delete</span>`;
        } else if ( task.task_status == 'accomplished'){
          tooltip = `
          <span class="task-view"><i class="fa-regular fa-eye"></i>View</span>
          <span class="task-delete"><i class="fa-regular fa-trash-can"></i>Delete</span>`;
        }

        if (task.task_status == 'accomplished'){
          dragAble = "false"
          timedisplay = 'Date Accomplished'
        }else if (task.task_status == 'to do'){
          timedisplay = 'Task Deadline'
          const taskDeadline = task.task_deadline;
          const formattedDeadline = formatDeadline(taskDeadline);
          oras = formattedDeadline;
        }else if (task.task_status == 'on going'){
          timedisplay = 'Remaining Time'
          const taskRem = task.rem_time;
          const formattedRem = formatDuration(taskRem);
          oras = formattedRem;
        }
        
        var taskElement = `<div class="task" draggable="${dragAble}">
          <div class="task-tooltip">
            ${tooltip}
          </div>
          <span class="task-name">${task.task_title}<i class='bx bx-dots-horizontal-rounded open-toolkit'></i>
            <input type="hidden" value="${task.task_title}" name="task_title" class="task_title">
          </span>
          <div class="task-body">
            <input type="hidden" value="${task.task_id}" name="task_id" class="task_id">
            <div class="task-time">
              <i class='bx bx-menu-alt-left'></i>
              <span title="${timedisplay}">
                <i class='bx bx-time-five' ></i>
                ${oras}
              </span>
            </div>
            <div class="user-assigned">
             ${empPics}
            </div>
          </div>
        </div>`;

        $('#task_id').val(task.task_id);
        if (task.task_status === "to do") {
          $('.todo').append(taskElement);
        } else if (task.task_status === "on going") {
          $('.on-going').append(taskElement);
        } else if (task.task_status === "accomplished") {
          
          $('.accomplished').append(taskElement);
        }
      });

      const draggables = document.querySelectorAll('.task');
      const droppables = document.querySelectorAll('.task-status');
      let originalParent = null;
      
      draggables.forEach(task => {
        task.addEventListener("dragstart", () => {
          task.classList.add('dragging');
          originalParent = task.parentNode;

        });
      
        task.addEventListener("dragend", () => {
          task.classList.remove('dragging');
          var id = event.target.querySelector('.task_id').value;
          console.log(id);
          var status = event.target.closest('.task-status').querySelector('h3').textContent.toLowerCase();
          console.log(status);

          if (status == 'accomplished') {
            handleAccomp(id, status);
          }else{
            updateTaskStatus(id, status, function(response) {
              if (response.statusCode == 200) {
                $("body").css('overflow', 'hidden');
                $(".formOverlay").addClass("active");
                $(".stat-loader").addClass("show");
                $(".loader").addClass("show");
                setTimeout(() => {
                  $("body").css('overflow', 'auto');
                  $(".formOverlay").removeClass("active");
                  $(".stat-loader").removeClass("show");
                  $(".loader").removeClass("show");
                  $('.notification .message').empty().text(response.message);
                  $(".notification").addClass("active")
                  $(".notif-progress").addClass("active");
                  setTimeout(() => {
                    $(".notification").removeClass("active")
                    setTimeout(() => {
                      $(".notif-progress").removeClass("active");
                    }, 2000);
                  }, 3000);
                  setTimeout(() => {
                    fetchTasks();
                  }, 300);
                }, 1000);
              }
            });
          };
      
          function handleAccomp(id, status) {
            $('.conf_accomp .deleteBody').html('Mark task as done?');
            $(".conf_accomp .ACM-header").html("<i class='fa-solid fa-check'></i>MARK AS DONE");
            showAccomp();
          
            $('.conf_accomp #cancl_delete').click(function() {
              $(this).unbind('click');
              id = "";
              status = "";
              hideAccomp();
              originalParent.appendChild(task);
            });
          
            $('.conf_accomp #conf_delete').click(function() {
              $(this).unbind('click');
              updateTaskStatus(id, status, function(response) {
                if (response.statusCode == 200) {
                  task.setAttribute('draggable', 'false');
                  $('.notification .message').empty().text(response.message);
                  $(".notification").addClass("active")
                  $(".notif-progress").addClass("active");
                  setTimeout(() => {
                    $(".notification").removeClass("active")
                    setTimeout(() => {
                      $(".notif-progress").removeClass("active");
                    }, 2000);
                  }, 3000);
                  setTimeout(() => {
                    fetchTasks();
                  }, 300);
                }
              });
              hideAccomp();
              handleDelCom(id)
            });
          }
        });
      });
      
      droppables.forEach(zone => {
        zone.addEventListener("dragover", (e) => {
          e.preventDefault();
      
          const bottomTask = insertInto(zone, e.clientY);
          const currentTask = document.querySelector('.dragging');
      
          if(!bottomTask){
            zone.appendChild(currentTask);
          }else{
            zone.insertBefore(currentTask, bottomTask);
          }
        });
      });
      
      const insertInto = (zone, mouseY) => {
        const tasks = zone.querySelectorAll('.task:not(.dragging)');
      
        let closestTask = null;
        let closestOffset = Number.NEGATIVE_INFINITY;
      
        tasks.forEach(task => {
          const { top } = task.getBoundingClientRect();
          const offset = mouseY - top;
      
          if(offset < 0 && offset > closestOffset) {
            closestOffset = offset;
            closestTask = task;
          };
        });
      
        return closestTask;
      };
    }
  });
}

function fetchEmployees() {
  $.ajax({
    url: "tasks-server.php?action=fetchEmployees",
    type: "POST",
    dataType: "json",
    success: function(response) {
      $('.taskTB tbody').empty();
      var data = response.data;
        $.each(data, function(index, value) {
          var stat = '';
          var empPic = value.emp_pic ? value.emp_pic : 'users.jpg';
          var empCon = `<div class="emp-pic"><img src="./uploads/${empPic}" alt="employee"></div><div class="emp-con">${value.emp_name} <br><span>0${value.emp_contact}</span></div>`;
          var empActions = `<i class='bx bxs-edit editEmp'"></i><i class='bx bxs-trash deleteEmp'></i>`;
          if (value.emp_status === "assigned") {
            stat = `<div class="emp-ass"><i class='bx bx-tired'></i>Assigned</div>`;
          } else {
            stat = `<div class="emp-not"><i class='bx bx-cool'></i>Waiting for Assignment</div>`;
          }
          $('.taskTB tbody').prepend('<tr>' +
            '<td class="emp">' + empCon + '</td>' +
            '<td>' + stat + '</td>' +
            '<td class="empActions">' + empActions + '</td>' +
            '<input type="hidden" class="emp_id" value="' + value.emp_id + '">' +
            '<input type="hidden" class="emp_name" value="' + value.emp_name + '">' +
            '<input type="hidden" class="emp_pic" value="' + value.emp_pic + '">' +
            '</tr>');
        });
      }
  });
}


function fetchResources() {
  $.ajax({
    url: "tasks-server.php?action=fetchResources",
    type: "POST",
    dataType: "json",
    success: function(response) {
      $('.resTB tbody').empty();
      var data = response.data;
        $.each(data, function(index, value) {
          var resActions = `<i class='bx bxs-edit editRes'></i><i class='bx bxs-trash deleteRes'></i>`;
          var quantity = value.quantity + ' ' + value.unit;
         
          $('.resTB tbody').prepend('<tr>' +
            '<td>' + value.res_name + '</td>' +
            '<td>' + value.nature + '</td>' +
            '<td>' + value.res_desc + '</td>' +
            '<td>' + quantity + '</td>' +
            '<td class="resActions">' + resActions + '</td>' +
            '<input type="hidden" class="res_id" value="' + value.resource_id + '">' +
            '<input type="hidden" class="res_name" value="' + value.res_name + '">' +
            '</tr>');
        });
      }
  });
}



//For dragging
$(document).ready(function() {

  fetchTasks();
  fetchEmployees();
  fetchResources();
  $('.taskForm .emp_optDEL').remove;

  $(document).on("click", ".open-toolkit", function() {
    $(this).closest('.task').find('.task-tooltip').addClass('show');
  });

  $(document).on("mouseup", function(e) {
    var tooltip = $('.task-tooltip');
    if (!tooltip.is(e.target) && tooltip.has(e.target).length === 0) {
      tooltip.removeClass('show');
    }
  });

  $("input.image").change(function() {
    var file = this.files[0];
    if (file) {
      var url = URL.createObjectURL(file);
      $(".preview_img").attr("src", url);
    }
  });
  
  function showEmpForm() {
    $(".formOverlay").addClass("active");
    $("body").css('overflow', 'hidden');
    $(".empForm").addClass("show");
  }
  
  function hideEmpForm() {
    $(".formOverlay").removeClass("active");
    $(".empForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $("#addEmp").click(function(e) {
    e.stopPropagation();
    $('.taskForm input[type="text"], .taskForm input[type="hidden"] .taskForm textarea').val('');
    $(".preview_img").attr("src", './assets/users.jpg')
    $(".empForm .ACM-header").html("<i class='fa-solid fa-circle-plus'></i>ADD EMPLOYEE");
    $('#empForm')[0].reset();
    $('.emp-actions .submit').text('Add Employee');
    $('.emp-actions .submit').attr('id', 'addEmp');
    showEmpForm();
  });

  $(".emp-actions .cancel").click(function(e) {
    e.stopPropagation();
    $('.taskForm input[type="text"], .taskForm input[type="hidden"] .taskForm textarea').val('');
    hideEmpForm();
  });

  function showtaskForm() {
    $(".formOverlay").addClass("active");
    $(".taskForm").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hidetaskForm() {
    $(".formOverlay").removeClass("active");
    $(".taskForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $(".addTask").click(function(e) {
    e.stopPropagation();
    $('.taskForm input[type="text"], .taskForm input[type="hidden"] .taskForm textarea').val('');
    $('.task-actions .submit').attr('id', 'addTask');
    $(".taskForm .ACM-header").html("<i class='fa-solid fa-circle-plus'></i>ADD TASK");
    $('#taskForm')[0].reset();
    $('.task-actions .submit').text('Add Task');
  
    var id = "";
    var taskUrl = "";
  
    if ($(this).attr("id") === "addAll") {
      taskUrl = "tasks-server.php?action=fetchAll";
    } else if ($(this).attr("id") === "addNotAdded") {
      taskUrl = "tasks-server.php?action=fetchNotAdded";
      id = $(this).closest('.task-body').find('input.task_id').val();
    }
    $.ajax({
      url: taskUrl,
      type: "POST",
      dataType: "json",
      data: { 
        task_id: id 
      },
      success: function(response) {
        var data = response.data;
        var empLabel = $('<label for="employee_opt">Assign to:</label>');
        var resLabel = $('<label for="resource_opt">Resources Needed:</label>');
        var empSelect =  $('<select name="employees[]" class="emp_optDEL" multiple id="employee_opt"></select>');
        var resSelect =  $('<select name="resources[]" class="res_optDEL" multiple id="resource_opt"></select>');
        var hiddenSelect =  $('<select id="hiddenSelect" name="res_add[]" multiple style="display: none;"></select>');
        var numCon =  $('<div class="numCon"></div>');

       
  
        var resQuantityMap = {};
        var unitsMap = {};

        var availableResource = false;
        var availableEmployee = false;

        data.forEach(function(value) {
          if (value.res_name) {
            $('<option>', { value: value.resource_id, text: value.res_name }).appendTo(resSelect);
            resQuantityMap[value.res_name] = value.quantity;
            unitsMap[value.res_name] = value.unit;
            availableResource = true;
          }

          if (value.emp_name) {
            $('<option>', { value: value.emp_id, text: value.emp_name }).appendTo(empSelect);
            availableEmployee = true;
          }
        });

        if (!availableResource) {
          resLabel.text('Sorry, no available resources.').css('color', '#d97706');
          resSelect.attr('disabled', 'disabled');
        }
        
        if (!availableEmployee) {
          empLabel.text('Sorry, no available employees.').css('color', '#d97706');;
          empSelect.attr('disabled', 'disabled');
        }
        
        console.log(resQuantityMap);
        empSelect.prop('selectedIndex', -1);
        resSelect.prop('selectedIndex', -1);
  
        $('#taskForm .form-group:eq(1)').append(empLabel);
        $('#taskForm .form-group:eq(1)').append(empSelect);
        $('#taskForm .form-group:eq(1)').append(resLabel);
        $('#taskForm .form-group:eq(1)').append(resSelect);
        $('#taskForm .form-group:eq(1)').append(hiddenSelect);
        $('#taskForm .form-group:eq(1)').append(numCon);

        new MultiSelectTag('employee_opt', {
          rounded: true,
          shadow: true,
          placeholder: 'Search Employees',
          tagColor: {
            textColor: '#327b2c',
            borderColor: '#92e681',
            bgColor: '#eaffe6',
          }
        });

        new MultiSelectTag('resource_opt', {
          rounded: true,
          shadow: true,
          placeholder: 'Search Resources',
          tagColor: {
            textColor: '#327b2c',
            borderColor: '#92e681',
            bgColor: '#eaffe6',
          },
          onChange: function(values) {
           
          
            var numCon = $('.numCon');
            numCon.find('.NC').remove();
            numCon.contents().remove();

            var nc = $('<div class="NC"></div>')
            var res_add = [];
            var hiddenSelect = $('.taskForm #hiddenSelect');
            console.log(hiddenSelect);

            values.forEach(function(value) {
              var resName = value.label;
              var quantity = resQuantityMap[resName];
              var unit = unitsMap[resName] || '';
            
              var span = '';
              if (typeof quantity !== 'undefined') {
                span = $('<span>').text('Remaining QTY: ' + quantity + ' ' + unit).addClass('res_quantity');
              }
            
              var label = '<label for="' + value.value + '">' + value.label + '</label>';
              var input = '<input type="number" name="res_add[' + value.value + ']" id="' + value.value + '" style="margin-bottom: 0.3rem;" />';
              var labelWithSpan = $(label).append(span);
              nc.append(labelWithSpan);
              nc.append(input);
            
              res_add[value.value] = $('#' + value.value).val();
            
              hiddenSelect.append($('<option>', { value: value.value, text: res_add[value.value] }));
            });
          
            numCon.append(nc);
            var eto1 = hiddenSelect.val();
            console.log(eto1);

            if (eto1.length === 0) {
              values.forEach(function(value) {
                eto1[value.value] = $('#' + value.value).val() || "undefined";
              });
            }
          }
        });

        $(".task-actions .cancel").click(function(e) {
          e.stopPropagation();
          $('.taskForm input[type="text"], .taskForm input[type="hidden"] .taskForm textarea').val('');
          $('#taskForm .form-group:eq(1)').empty();
          hidetaskForm();
        });
      }
    });
    showtaskForm();
  });


  

  function showResForm() {
    $(".formOverlay").addClass("active");
    $(".resForm").addClass("show");
    $("body").css('overflow', 'hidden');
  }
  
  function hideResForm() {
    $(".formOverlay").removeClass("active");
    $(".resForm").removeClass("show");
    $("body").css('overflow', 'auto');
  }

  $("#addRes").click(function(e) {
    e.stopPropagation();
    $('.resForm input[type="text"], .reskForm input[type="hidden"] .resForm textarea').val('');
    $('.res-actions .submit').attr('id', 'addRes');
    $(".resForm .ACM-header").html("<i class='fa-solid fa-circle-plus'></i>ADD RESOURCE");
    $('#resForm')[0].reset();
    $('.res-actions .submit').text('Add Resource');
    showResForm();
  });

  $(".res-actions .cancel").click(function(e) {
    e.stopPropagation();
    $('.resForm input[type="text"], .resForm input[type="hidden"] .resForm textarea').val('');
    hideResForm();
  });

  $('.task1').click(function() {
    fetchTasks();
    $(".task-board-container").css("display", "flex");
    $(".empBody").css("display", "none");
    $(".resBody").css("display", "none");
    $(".task1").addClass("on");
    $(".task2").removeClass("on");
    $(".task3").removeClass("on");
  });

  $('.task2').click(function() {
    fetchEmployees();
    $(".task-board-container").css("display", "none");
    $(".empBody").css("display", "flex");
    $(".resBody").css("display", "none");
    $(".task1").removeClass("on");
    $(".task2").addClass("on");
    $(".task3").removeClass("on");
  });

  $('.task3').click(function() {
    fetchResources();
    $(".task-board-container").css("display", "none");
    $(".empBody").css("display", "none");
    $(".resBody").css("display", "flex");
    $(".task1").removeClass("on");
    $(".task2").removeClass("on");
    $(".task3").addClass("on");
  });


  $("#taskForm").on("submit", function(e) {
    e.preventDefault();
    $.ajax({
      url: "tasks-server.php?action=insertTask",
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
          hidetaskForm();
          $('#taskForm .form-group:eq(1)').empty();
          $('#taskForm')[0].reset();
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchTasks();
            fetchEmployees();
            fetchResources();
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


  function showDeleteTask() {
    $(".dcOverlay").addClass("active");
    $(".delete_task").addClass("show");
    $(document.body).css('overflow', 'hidden');
  }
  
  function hideDeleteTask() {
    $(".dcOverlay").removeClass("active");
    $(".delete_task").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }


  $(document).on("click", ".task-delete", function() {
    var id = $(this).closest(".task").find(".task_id").val();
    var taskName = $(this).closest(".task").find(".task_title").val();
    $(this).closest('.task').find('.task-tooltip').removeClass('show');
    handleDeleteTask(id, taskName);
  });

  function handleDeleteTask(id, taskName) {
    $('.delete_task .deleteBody').html('Do you really want to delete <strong>' + taskName + '</strong> from Tasks?');
    $(".delete_task .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE TASK");
    showDeleteTask();
  
    $('.delete_task #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      hideDeleteTask();
    });
  
    $('.delete_task #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "tasks-server.php?action=deleteTask",
        type: "POST",
        dataType: "json",
        data: {
          id:id,
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            hideDeleteTask();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchTasks()
              fetchEmployees();
              fetchResources();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }


  $("#empForm").on("submit", function(e) {
    var url = "";
    if ($(".emp-actions .submit").prop("id") === "addEmp") {
      url = "tasks-server.php?action=addEmp";
    } else if ($(".emp-actions .submit").prop("id") === "editEmp") {
      url = "tasks-server.php?action=editEmp";
    }  
    console.log(url);
    e.preventDefault();
    var defImage = "./assets/users.jpg";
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
          hideEmpForm();
          $('#empForm')[0].reset();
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
            fetchEmployees();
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


  $(document).on("click", ".editEmp", function() {
    var id = $(this).closest('tr').find(".emp_id").val();
    $('.emp-actions .submit').text('Save');
    $('.emp-actions .submit').attr('id', 'editEmp');
    $.ajax({
      url: "tasks-server.php?action=fetchSingleEmp",
      type: "POST",
      dataType: "json",
      data: {
        id: id
      },
      success: function(response) {
        var data = response.data;
        $(".empForm input[name='emp_id']").val(id);
        $(".empForm input[name='emp_name']").val(data.emp_name);
        $(".empForm input[name='emp_contact']").val(data.emp_contact);
        $(".empForm .preview_img").attr("src", "uploads/" + data.emp_pic + "");
        $(".empForm #image_old").val(data.emp_pic);
        $(".empForm .ACM-header").html("<i class='fa-solid fa-pen-to-square'></i>EDIT EMPLOYEE");
        showEmpForm();
      }
    });
  });


  function showDeleteEmp() {
    $(".dcOverlay").addClass("active");
    $(".delete_employee").addClass("show");
    $(document.body).css('overflow', 'hidden');
  }
  
  function hideDeleteEmp() {
    $(".dcOverlay").removeClass("active");
    $(".delete_employee").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }


  $(document).on("click", ".deleteEmp", function() {
    var id = $(this).closest("tr").find(".emp_id").val();
    var empName = $(this).closest("tr").find(".emp_name").val();
    var empPic = $(this).closest("tr").find(".emp_pic").val();
    handleDeleteEmployee(id, empName, empPic);
  });

  function handleDeleteEmployee(id, empName, empPic) {
    $('.delete_employee .deleteBody').html('Do you really want to delete <strong>' + empName + '</strong> from Employees?');
    $(".delete_employee .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE EMPLOYEE");
    showDeleteEmp();
  
    $('.delete_employee #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      empPic = "";
      hideDeleteEmp();
    });
  
    $('.delete_employee #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "tasks-server.php?action=deleteEmployee",
        type: "POST",
        dataType: "json",
        data: {
          id:id,
          image: empPic
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteEmp();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchEmployees();
            }, 500);
          } else if(response.statusCode == 500) {
            $("#errorToast").toast("show");
            $("#errorMsg").html(response.message);
          }
        }
      })
    })
  }


  $("#resForm").on("submit", function(e) {
    var url = "";
    if ($(".res-actions .submit").prop("id") === "addRes") {
      url = "tasks-server.php?action=addResource";
    } else if ($(".res-actions .submit").prop("id") === "editRes") {
      url = "tasks-server.php?action=editResource";
    }  
    console.log(url);
    e.preventDefault();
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
          hideResForm();
          $('#resForm')[0].reset();
          $(".notification").addClass("active")
          $(".notif-progress").addClass("active");
          setTimeout(() => {
            $(".notification").removeClass("active")
            setTimeout(() => {
              $(".notif-progress").removeClass("active");
            }, 2000);
          }, 3000);
          setTimeout(() => {
            fetchResources();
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


  $(document).on("click", ".editRes", function() {
    var id = $(this).closest('tr').find(".res_id").val();
    $('.res-actions .submit').text('Save');
    $('.res-actions .submit').attr('id', 'editRes');
    $.ajax({
      url: "tasks-server.php?action=fetchSingleRes",
      type: "POST",
      dataType: "json",
      data: {
        id: id
      },
      success: function(response) {
        var data = response.data;
        $(".resForm input[name='res_id']").val(id);
        $(".resForm input[name='res_name']").val(data.res_name);
        $(".resForm select[name='nature']").val(data.nature);
        $(".resForm textarea[name='res_desc']").val(data.res_desc);
        $(".resForm input[name='quantity']").val(data.quantity);
        $(".resForm select[name='unit']").val(data.unit);
        $(".resForm .ACM-header").html("<i class='fa-solid fa-pen-to-square'></i>EDIT RESOURCE");
        showResForm();
      }
    });
  });


  function showDeleteRes() {
    $(".dcOverlay").addClass("active");
    $(".delete_resource").addClass("show");
    $(document.body).css('overflow', 'hidden');
  }
  
  function hideDeleteRes() {
    $(".dcOverlay").removeClass("active");
    $(".delete_resource").removeClass("show");
    $(document.body).css('overflow', 'auto');
  }


  $(document).on("click", ".deleteRes", function() {
    var id = $(this).closest("tr").find(".res_id").val();
    var resName = $(this).closest("tr").find(".res_name").val();
    handleDeleteResource(id, resName);
  });

  function handleDeleteResource(id, resName) {
    $('.delete_resource .deleteBody').html('Do you really want to delete <strong>' + resName + '</strong> from Resources?');
    $(".delete_resource .ACM-header").html("<i class='fa-solid fa-trash'></i>DELETE RESOURCES");
    showDeleteRes();
  
    $('.delete_resource #cancl_delete').click(function() {
      $(this).unbind('click');
      id = "";
      console.log(id);
      hideDeleteRes();
    });
  
    $('.delete_resource #conf_delete').click(function() {
      $(this).unbind('click');
      $.ajax({
        url: "tasks-server.php?action=deleteResource",
        type: "POST",
        dataType: "json",
        data: {
          id:id
        },
        success: function(response) {
          if(response.statusCode == 200) {
            $('.notification .message').empty().text(response.message);
            console.log(response.message);
            hideDeleteRes();
            $(".notification").addClass("active")
            $(".notif-progress").addClass("active");
            setTimeout(() => {
              $(".notification").removeClass("active")
              setTimeout(() => {
                $(".notif-progress").removeClass("active");
              }, 2000);
            }, 3000);
            setTimeout(() => {
              fetchResources();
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




