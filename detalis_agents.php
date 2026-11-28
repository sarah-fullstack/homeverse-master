<?php 
include("header.php");


?>

<style>

/* القسم الرئيسي المطابق للصورة */
    .property-details-section {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 10%;
        gap: 60px;
        flex-wrap: wrap;
    }

    /* تنسيق الصور المتداخلة نفس الستايل المربع مع الصورة العائمة */
    .images-wrapper {
        position: relative;
        width: 450px;
        height: 450px;
    }
    .main-img-box {
        width: 380px;
        height: 360px;
        background: #fff;
        padding: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border-radius: 300px;
    }
    .main-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 400px;
    }
    .floating-img-box {
        position: absolute;
        bottom: -20px;
        left: -40px;
        width: 220px;
        height: 160px;
        background: #fff;
        padding: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        border-radius: 400px;
    }
    .floating-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 4px;
    }

    /* جهة النصوص والمواصفات */
    .content-box {
        flex: 1;
        max-width: 550px;
    }
    .subtitle {
        color: #ff5a3c;
        background: #ffeeeb;
        display: inline-block;
        padding: 6px 14px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .content-box h1 {
        font-size: 38px;
        color: #1a1a1a;
        line-height: 1.2;
        margin-bottom: 15px;
    }
    .content-box p.description-text {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    /* شبكة المميزات المصغرة */
    .features-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 30px;
    }
    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: #444;
        font-weight: 500;
    }
    .feature-icon {
        width: 35px;
        height: 35px;
        background: #ffeeeb;
        color: #ff5a3c;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
    }

    .price-quote-box {
        border-right: 4px solid #ff5a3c;
        background: #fff5f4;
        padding: 15px 20px;
        font-size: 16px;
        color: #ff5a3c;
        font-weight: bold;
        margin-bottom: 30px;
        border-radius: 0 4px 4px 0;
    }

    .broker-card {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }
    .broker-card h3 {
        font-size: 16px;
        margin-bottom: 10px;
        color: #222;
    }
    .broker-card p {
        font-size: 14px;
        color: #555;
        margin-bottom: 5px;
    }
</style>

<body>

    
    <?php
include_once("db.php");
if(isset($_GET['id'])){
    $id=$_GET['id'];
$sql = "SELECT agents.*, COUNT(properties.id) AS active_properties 
        FROM agents 
        LEFT JOIN properties ON agents.id = properties.agents_id 
        WHERE agents.id = :id 
        GROUP BY agents.id";
 
$q = $conn->prepare($sql);
$q->execute([':id' => $id]);
$agents_1 = $q->fetch(PDO::FETCH_ASSOC);



}

?>


<div class="property-details-section">
    
    <div class="images-wrapper">
        <div class="main-img-box" >
            <img src="./assets/images/<?php echo  $agents_1['image']; ?>" alt="صورة العقار الرئيسية">
        </div>
       
    </div>

    <div class="content-box">    
        
            <p><span class="subtitle" style="font-size:27px">تفاصيل  الوكيل</span></p>

            <h2  class="subtitle" style="color:20px"> <?php echo $agents_1['name']; ?></h2><br>

    <a href= "https://wa.me/<?php echo $agents_1['phone']; ?>"  class="subtitle" style="text-decoration:none"> phone :<?php echo $agents_1['phone']; ?>:
           
</a>
               <br> <a href= "mailto:" style="text-decoration:none"  class="subtitle">email:
            <?php echo $agents_1['email']; ?><br>
</a><br>
            <p  class="subtitle"> active listings :
              <?php echo $agents_1['active_properties']; ?><br>
            </p><br>
            <p class="subtitle">member since:
              <?php echo $agents_1['member_since']; ?>
            </p>
             

                        <ul>
    

          </div>

        </div>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>
</html>