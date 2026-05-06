<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- Component Libraries Init -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/css/multi-select-tag.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>

  <?php include "success-notif.php"; ?>

  <!-- Forms For Crops -->

  <div id="form" class="CropForm">
    <div class="ACM-header">
      <i class="fa-solid fa-circle-plus"></i>
      ADD CROP
    </div><hr>
    <form id="CropForm" method="POST">
      <div class="form-group">
        <label for="crop_name">Crop's Name</label>
        <input type="text" name="crop_name" id="crop_name">
        <input type="hidden" name="crop_id" id="crop_id">
      </div>
      <div class="form-group">
        <div class="form-group-class">
          <label for="crop_class">Class</label>
          <select name="crop_class" id="crop_class">
            <option value="">None</option>
            <option value="A">Class A</option>
            <option value="B">Class B</option>
            <option value="C">Class C</option>
          </select>
        </div>
        <div class="form-group-price">
          <label for="crop_price">Price per KG</label>
          <i class="fa-solid fa-peso-sign"></i>
          <input type="number" min="0" name="crop_price" id="crop_price">
        </div>
      </div>
      <div class="form-group-image">
        <div class="preview">
          <img class="preview_img" src="./assets/LOGO.png" alt="">
        </div>
        <div class="upload-box">
          <input type="file" class="image" name="image" accept="image/*">
          <input type="hidden" name="image_old" id="image_old">
          <span><strong>Choose an image...</strong><br>or drag and drop file here</span>
        </div>
      </div>
      <div class="form-group">
        <label for="crop_desc">Description   <small>(Optional)</small></label>
        <textarea id="crop_desc" name="crop_desc" rows="4" cols="55"></textarea>
      </div>
    </form>
    <div class="ACM-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="CropForm" class="submit">Add Crop</button>
    </div>
  </div>

  <div id="form" class="LandForm">
    <div class="LCM-header">
      <i class="fa-solid fa-circle-plus"></i>
      ADD LAND
    </div><hr>
    <form id="LandForm" method="POST">
      <div class="form-group">
        <label for="land_name">Land's Name</label>
        <input type="text" name="land_name" id="land_name">
        <input type="hidden" name="land_id" id="land_id">
      </div>
      <div class="form-group">
        <label for="land_area">Land Area (M²)</label>
        <i class="fa-solid fa-arrows-left-right"></i>
        <input type="number" min="0" name="land_area" id="land_area">
      </div>
      <div class="form-group">
        <label for="land_desc">Description   <small>(Optional)</small></label>
        <textarea id="land_desc" name="land_desc" rows="7" cols="55"></textarea>
      </div>
    </form>
    <div class="LCM-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="LandForm" class="submit">Add Land</button>
    </div>
  </div>


  <div id="form" class="CropLandForm">
    <div class="CL-header">
      <i class="fa-solid fa-circle-plus"></i>
      ADD CROPS TO: <span>SILANGAN</span>
    </div><hr>
    <form id="CropLandForm" method="POST">
      <div class="form-group">
        <input type="hidden" name="land_name" id="land_name">
        <input type="hidden" name="land_id" id="land_id">
      </div>
      <div class="form-group">
        <label for="land_area">Available Remaining Space (M²)</label>
        <i class="fa-solid fa-arrows-left-right"></i>
        <input type="number" readonly="readonly" min="0" name="land_area" id="land_area">
      </div>
      <div class="form-group">
        <label for="crops_add">Select Crops to be added</label>
        <select name="crops_add[]" multiple id="crops_add">
        <select id="hiddenSelect" name="crops_addArea[]" multiple style="display: none;"></select>
        </select>
        <div class="cropsCon">
          <h5>Farmspace allocation (M²)</h5><br>
        </div>
      </div>
    </form>
    <div class="CL-actions">
      <button class="cancel" id="tite">Cancel</button>
      <button type="submit" form="CropLandForm" class="submit">Add Crops</button>
    </div>
  </div>

  <div id="form" class="toHarvest">
    <div class="CL-header">
    <i class='bx bxs-edit-alt'></i>
      MANAGE CROPS AT: <span>SILANGAN</span>
    </div><hr>
    <form id="toHarvest" method="POST">
      <div class="form-group idDine" style="display: none;">
        <input type="hidden" name="land_id" id="land_id">
        <input type="hidden" name="crop_id" id="crop_id">
        <input type="hidden" name="def_area" id="def_area">
        <!-- <input type="hidden" name="crop_price" id="def_area"> -->
      </div>
      <div class="form-group">
        <div class="dateDivMain">
          <div class="dateDiv">
            <label for="plant_date">Set plant date:</label>
            <input type="datetime-local" name="plant_date" id="plant_date">  
          </div>
          <div class="dateDiv">
            <label for="harvest_date">Set harvest date:</label>
            <input type="datetime-local" name="harvest_date" id="harvest_date">  
          </div>
        </div>
        <div class="areaDiv">
          <label for="land_area">Available Remaining Space (M²)</label>
          <i class="fa-solid fa-arrows-left-right"></i>
          <input type="number" name="land_area" readonly="readonly" id="land_area">
        </div>
      </div>
      <div class="form-group">
        <label for="price_kg">New price per KG</label>
        <input type="number" min="0" name="price_kg" id="price_kg" style="margin-bottom: 1rem;">
        <label for="crops_add">New space allocation:</label>
        <input type="number" name="newland_area" id="newland_area">
      </div>
    </form>
    <div class="CL-actions">
      <button class="cancel">Cancel</button>
      <button type="submit" form="toHarvest" class="submit">Update</button>
    </div>
  </div>




  <!-- Component Libraries Init -->
  <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/js/multi-select-tag.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <!-- Local JS -->
  <script defer src="crops-function.js"></script>
</body>
</html>