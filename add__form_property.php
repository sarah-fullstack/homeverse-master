
<?php 
include_once('db.php');
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add_property</title>
</head>
<style>

  body {
        background-color: #f8f9fa;
        color: #212529;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .property-container {
        background: #ffffff;
        width: 100%;
        max-width: 800px;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .header-section {
        text-align: center;
        margin-bottom: 35px;
    }

    .header-section p {
        color: #ff6a3d;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .header-section h2 {
        font-size: 28px;
        color: #212529;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        outline: none;
        font-size: 15px;
        background: #fff;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus {
        border-color: #ff6a3d;
        box-shadow: 0 0 0 3px rgba(255, 106, 61, 0.15);
    }

    .file-upload-box {
        border: 2px dashed #ddd;
        border-radius: 6px;
        padding: 15px;
        background: #fafafa;
        text-align: center;
        transition: border-color 0.3s ease;
    }

    .file-upload-box:hover {
        border-color: #ff6a3d;
    }

    input[type="file"] {
        width: 100%;
        font-size: 14px;
        color: #555;
    }

    .submit-btn {
        width: 100%;
        background-color: #ff6a3d;
        color: white;
        border: none;
        padding: 14px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 10px;
    }

    .submit-btn:hover {
        background-color: #e55a30;
    }

    /* التجاوب مع الشاشات الصغيرة (الهواتف) */
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .form-row > div {
            margin-bottom: 20px;
        }
        .property-container {
            padding: 20px;
        }
    }
</style>

<body>
  <div>
<div style="text-align: center; margin-bottom: 30px;">
  <p style="color: #ff6a3d; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 5px;">Add New Property</p>
  <h2 style="font-size: 32px; color: #212529; font-weight: 700;">List Your Property With Us</h2>
</div>

    <form action="add_property_process.php" method="POST" enctype="multipart/form-data">
  
  <!-- Property Title -->
  <div class="form-group">
    <label>Property Title</label>
    <input type="text" name="title" placeholder="e.g. New Apartment Nice View">
  </div>

  <!-- Price & Type -->
  <div class="form-row">
    <div class="form-group" style="margin-bottom: 0;">
      <label>Price</label>
      <input type="text" name="price" placeholder="e.g. $150,000">
    </div>
    <div class="form-group" style="margin-bottom: 0;">
      <label>Type</label>
      <select name="type">
        <option value="rent">For Rent</option>
        <option value="sale">For Sale</option>
      </select>
    </div>
  </div>
  
  <!-- Location -->
  <div class="form-group">
    <label>Location</label>
    <input type="text" name="location" placeholder="e.g. Belmont Gardens, Chicago">
  </div>

  <!-- Rooms & Bathrooms -->
  <div class="form-row">
    <div class="form-group" style="margin-bottom: 0;">
      <label>Rooms</label>
      <input type="number" name="rooms" placeholder="3">
    </div>
    <div class="form-group" style="margin-bottom: 0;">
      <label>Bathrooms</label>
      <input type="number" name="bathrooms" placeholder="2">
    </div>
  </div>

  <!-- Area & Images -->
  <div class="form-row">
    <div class="form-group" style="margin-bottom: 0;">
<label>Area (sqft)</label>
      <input type="number" name="area" placeholder="3450">
    </div>
    <div class="form-group" style="margin-bottom: 0;">
      <label>Main Image</label>
      <div class="file-upload-box">
          <input type="file" name="image" multiple>
      </div>
    </div>
  </div>

  <!-- Additional Image -->
  <div class="form-group">
    <label>Additional Image</label>
    <div class="file-upload-box">
        <input type="file" name="additional_image" multiple>
    </div>
    <div class="form-group">
    <label>amenitie</label>
    <input type="text" name="amenitie" placeholder="e.g. Private Garden">
  </div>
  </div>
<?php if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin"): ?>
    <select name="agents_id" class="field-value" required style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 15px;">
        <option value="">-- Select Agent --</option>
        <?php
        $agents_stmt = $conn->query("SELECT id, name FROM agents");
        while ($ag = $agents_stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='" . $ag['id'] . "'>" . ($ag['name']) . "</option>";
        }
        ?>
    </select>  
<?php else: ?>
<input type="hidden" name="agents_id" value="<?php echo ($_SESSION['agents_id'] ?? ''); ?>"><?php endif; ?>


<div style="margin-bottom: 25px;">
    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Description</label>
    <textarea name="description" rows="4" placeholder="Enter property description...
" style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px; resize: vertical;"></textarea>
  </div>

  <button type="submit" class="submit-btn" name="Submit_Property">Submit Property</button>

</form>


</body>
</html>