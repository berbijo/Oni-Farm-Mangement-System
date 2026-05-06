<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="./styles/generalStyle.css">
  <link rel="stylesheet" href="./styles/cropStyle.css">
  <link rel="stylesheet" href="./styles/taskStyle.css">
</head>
<body>
<div class="blurOverlay"></div>

<div class="toLogin m1">
  <div class="cardHeader">
    <i class='bx bx-error-circle'></i>
    Session Inactive
  </div>
  <div class="cardContent">
    Please Login again to continue...
  </div>
  <div class="cardFooter">
    <div class="three-body m1" id="login_loader">
      <div class="three-body__dot"></div>
      <div class="three-body__dot"></div>
      <div class="three-body__dot"></div>
    </div>
    <button class="toLoginBtn" id="toLoginBtn">
      Log In
    </button>
  </div>
</div>

<div class="toLogin logout" id="conf_logout">
  <div class="cardHeader logout">
    <i class='bx bx-log-out-circle'></i>
    Log Out
  </div>
  <div class="cardContent logout">
    Do you wish to logout?
  </div>
  <div class="cardFooter logout">
    <div class="three-body logout">
      <div class="three-body__dot"></div>
      <div class="three-body__dot"></div>
      <div class="three-body__dot"></div>
    </div>
    <div class="buttons">
      <button class="toLoginBtn" id="confirm_logout">
        Yes
      </button>
      <button class="toLoginBtn" id="cancel_logout">
        No
      </button>
    </div>
  </div>
</div>

<div class="dcOverlay"></div>

<div class="delete_crop">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="delete_land">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="delete_cropland">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="delete_resource">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="delete_employee">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="delete_task">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>
<div class="conf_accomp">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Yes</button>
  </div>
</div>
<div class="delete_accomp">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="conf_delete">OK</button>
  </div>
</div>
<div class="harvest_sales">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
  <button id="cancl_delete">Cancel</button>
  <button id="conf_delete">OK</button>
  </div>
</div>

<div class="delCom_conf">
  <div class="ACM-header">
  </div><hr>
  <div class="harvBody">
    <form method="POST" id="delComCONF">
      Please Input Total Expense: <br>
      <input type="number" placeholder="Total Expense" min="0" name="total_expense" id="total_expense"><br>
      <input id="task_id" type="hidden" name="task_id">
    </form>
  </div>
  <div class="harvActions">
    <button id="cancl_delete">No expense</button>
    <button type="submit" form="delComCONF" id="conf_delete">SET</button>
  </div>
</div>

<div class="delete_sales">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>

<div class="delete_expense">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Delete</button>
  </div>
</div>

<div class="harvest_conf">
  <div class="ACM-header">
  </div><hr>
  <div class="harvBody">
    <form method="POST" id="harvestCONF">
      Please Input: <br>
      <input type="number" placeholder="Total Harvest in KG" min="0" name="harvested_kg" id="harvested_kg"><br>
      <input type="number" placeholder="Total Expense" min="0" name="total_expense" id="total_expense"><br>
      <input id="crop_id" type="hidden" name="crop_id">
      <input id="land_id" type="hidden" name="land_id">
      <input id="crop_name" type="hidden" name="crop_name">
      <input id="land_name" type="hidden" name="land_name">
      <input id="crop_price" type="hidden" name="crop_price">
    </form>
  </div>
  <div class="harvActions">
    <button id="cancl_harvest">Cancel</button>
    <button type="submit" form="harvestCONF" id="conf_harvest">Harvest</button>
  </div>
</div>


<div class="sales_conf">
  <div class="ACM-header">
  </div><hr>
  <div class="harvBody">
    <form method="POST" id="salesCONF">
      Please Input New Values: <br>
      <label style="margin-top: -1rem;" for="harvested_kg">New total harvested kg:</label><br>
      <input type="number" placeholder="Total Harvest in KG" min="0" name="harvested_kg" id="harvested_kg"><br>
      <label for="total_sales">New total sales:</label><br>
      <input type="number" placeholder="Total Sales" min="0" name="total_sales" id="total_sales"><br>
      <input id="sales_id" type="hidden" name="sales_id">
    </form>
  </div>
  <div class="harvActions">
    <button id="cancl_sales">Cancel</button>
    <button type="submit" form="salesCONF" id="conf_sales">Update</button>
  </div>
</div>


<div class="expense_conf">
  <div class="ACM-header">
  </div><hr>
  <div class="harvBody">
    <form method="POST" id="expenseCONF">
      Please Input New Values: <br>
      <label for="total_sales">New total expenditure:</label><br>
      <input type="number" placeholder="Total expenditure" min="0" name="expenditure" id="expenditure"><br>
      <input id="expense_id" type="hidden" name="expense_id">
    </form>
  </div>
  <div class="harvActions">
    <button id="cancl_expense">Cancel</button>
    <button type="submit" form="expenseCONF" id="conf_expense">Update</button>
  </div>
</div>

<div class="accept-reg">
  <div class="ACM-header"></div><hr>
  <div class="deleteBody"></div>
  <div class="deleteActions">
    <button id="cancl_delete">Cancel</button>
    <button id="conf_delete">Accept</button>
  </div>
</div>

</body>
</html>