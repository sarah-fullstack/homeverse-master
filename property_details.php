 <?php include("header.php");?>

<style>

 body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; color: #333; margin: 0; padding: 0px; direction: ltr ; width:100;   }
.property-container {
     max-width: 1600px; margin: 0px auto; background: #ffffff;
      border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); overflow: hidden; padding: 30px; }
 .property-gallery { display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 25px; border-radius: 12px; overflow: hidden; }
.main-image img { width: 100%; height: 380px; object-fit: cover; border-radius: 10px; transition: transform 0.3s ease; }
.main-image img:hover { transform: scale(1.02); }
.sub-images-grid { display: flex; flex-direction: column; gap: 15px; }
.sub-images-grid img { width: 100%; height: 182.5px; object-fit: cover; border-radius: 10px; transition: transform 0.3s ease;  }
.sub-images-grid img:hover { transform: scale(1.03); }
/* قسم السعر وعنوان العقار */
 .property-info-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }

.price  { font-size: 28px; font-weight: bold; color: #ff5a3c; text-align:center;}
.property-title { font-size: 24px; font-weight: 700; color: #2b2d42; margin-bottom: 15px; }
/* الموقع والنوع */ .features-list { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; margin-bottom: 20px; }
.property-location { font-size: 16px; color: #6c757d; display: flex; align-items: center; gap: 5px; }
.card-badge.green { background-color: #e8f5e9; color: #2e7d32; padding: 6px 14px; border-radius: 20px; font-size: 14px;
     font-weight: 600; text-transform: uppercase; }
/* عناصر الميزات (غرف، حمامات، مساحة...) */ 
.features-list{
float:left;
clear: both;
}
.features-list .feature-item { background: #f1f3f5; padding: 10px 18px; border-radius: 8px; font-size: 15px; color: #495057;
     display: flex; align-items: center; gap: 8px; border: 1px solid #e9ecef; }
/* قسم الوصف */ .description { margin-top: 30px; border-top: 1px solid #e9ecef; padding-top: 20px; }
.description h3 { font-size: 20px; color: #2b2d42; margin-bottom: 12px; text-transform: capitalize; float:left;
clear: both;}
.description p { font-size: 16px; line-height: 1.8; color: #555;float:left;
clear: both; }
/* التجاوب مع الشاشات الصغيرة (الهواتف) */ @media (max-width: 768px) { .property-gallery { grid-template-columns: 1fr; }
.sub-images-grid {
    flex-direction: row;
}

.sub-images-grid img {
    height: 120px;
}

.main-image img {
    height: 250px;
}

.property-container {
    padding: 15px;
    margin: 10px;
}
}
    </style>



    <body>


    <?php
include_once("db.php");

if(isset($_GET['id'])){
    $id=$_GET['id'];
    

    $sql = "SELECT 
                properties.*, 
                agents.name AS agent_name
            FROM properties 
            LEFT JOIN agents ON properties.agents_id = agents.id
             where properties.id= :id" ;

    $q = $conn->prepare($sql);
    $q->execute([':id' => $id]);
    $property= $q->fetchAll(PDO::FETCH_ASSOC);     
    
    foreach($property as $properties_1) {
 
      
$sql_images = "SELECT image FROM images_property WHERE id_property = :id";
$q_img = $conn->prepare($sql_images);
$q_img->execute([':id' => $id]);
$sub_images = $q_img->fetchAll(PDO::FETCH_ASSOC); 
          ?>
       
 <div class="property-container">
    

    <div class="property-gallery">
        <div class="main-image">
            <img src="./assets/images/<?php echo $properties_1['image'];?>" alt="العقار الرئيسي">
        </div>
       <div class="sub-images-grid">
        <?php 
        if (!empty($sub_images)) {
            foreach($sub_images as $sub_img) {  ?>

         <img src="./assets/images/<?php echo $sub_img['image'];?>" alt="العقار الفرعي ">
        <?php  }
        } else {
            echo '<p>لا توجد صور إضافية لهذا العقار</p>';
        }
        ?>
    </div>
    
    </div>

    <div class="property-info-section">
        
        <div class="price"><?php echo $properties_1['price']; ?> <span style="font-size: 14px; color: #888;"></span></div>
           </div>  <div class="property-title"><?php echo $properties_1['title']; ?></div><br>

    <div class="features-list">
    <div class="property-location">location :<?php echo $properties_1['location']; ?></div>  <br>           
    <div class="card-badge green"><?php echo $properties_1['type'] ;?></div>
    </div>
    <div class="features-list">
    
        <div class="feature-item">🛏️ <strong><?php echo $properties_1['rooms']; ?></strong> rooms </div>
        <div class="feature-item">🚿 <strong><?php echo $properties_1['bathrooms']; ?></strong> bathrooms</div>
        <div class="feature-item">📐 <strong><?php echo $properties_1['area']; ?></strong> area </div>
        <div class="feature-item">⛱ <strong><?php echo $properties_1['amenities']; ?></strong> amenities</div> <br>   <!-- وصف العقار بالتفصيل -->


    </div>

    <div class="description">
        <h3> description</h3>
        <p>
     <?php echo $properties_1['description']; ?>        </p>
    </div>
    </div>

</div>
<br>
<br>
<br>
<br>

<?php }} ?>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>
</html>

