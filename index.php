 <?php include("header.php");
 ?>

  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="hero" id="home">
        <div class="container">

          <div class="hero-content">

            <p class="hero-subtitle">
              <ion-icon name="home"></ion-icon>

              <span>Real Estate Agency</span>
            </p>

            <h2 class="h1 hero-title">Find Your Dream House By Us</h2>

            <p class="hero-text">
              Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore.
            </p>
<a href="contact.php"><button class="btn">Make An Enquiry</button>
</a>

          </div>

          <figure class="hero-banner">
            <img src="./assets/images/hero-banner.png" alt="Modern house model" class="w-100">
          </figure>

        </div>
      </section>





      <!-- 
        - #ABOUT
      -->

      <section class="about" id="about">
        <div class="container">

          <figure class="about-banner">
            <img src="./assets/images/about-banner-1.png" alt="House interior">

            <img src="./assets/images/about-banner-2.jpg" alt="House interior" class="abs-img">
          </figure>

          <div class="about-content">

            <p class="section-subtitle">About Us</p>

            <h2 class="h2 section-title">The Leading Real Estate Rental Marketplace.</h2>

            <p class="about-text">
              Over 39,000 people work for us in more than 70 countries all over the This breadth of global coverage,
              combined with
              specialist services
            </p>

            <ul class="about-list">

              <li class="about-item">
                <div class="about-item-icon">
                  <ion-icon name="home-outline"></ion-icon>
                </div>

                <p class="about-item-text">Smart Home Design</p>
              </li>

              <li class="about-item">
                <div class="about-item-icon">
                  <ion-icon name="leaf-outline"></ion-icon>
                </div>

                <p class="about-item-text">Beautiful Scene Around</p>
              </li>

              <li class="about-item">
                <div class="about-item-icon">
                  <ion-icon name="wine-outline"></ion-icon>
                </div>

                <p class="about-item-text">Exceptional Lifestyle</p>
              </li>

              <li class="about-item">
                <div class="about-item-icon">
                  <ion-icon name="shield-checkmark-outline"></ion-icon>
                </div>

                <p class="about-item-text">Complete 24/7 Security</p>
              </li>

            </ul>

            <p class="callout">
              "Enimad minim veniam quis nostrud exercitation
              llamco laboris. Lorem ipsum dolor sit amet"
            </p>

            <a href="#service" class="btn">Our Services</a>

          </div>

        </div>
      </section>





      <!-- 
        - #SERVICE
      -->
<?php 

require_once 'db.php';

$stmt = $conn->query("SELECT * FROM services ORDER BY id DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
      <section class="service" id="service">
        <div class="container">

          <p class="section-subtitle">Our Services</p>

          <h2 class="h2 section-title">Our Main Focus</h2>

          <ul class="service-list">

            <?php foreach ($services as $service): ?>

<li>
    <div class="service-card">

        <div class="card-icon">
            <img src="./assets/images/<?= htmlspecialchars($service['image']) ?>" alt="Service icon">
        </div>

        <h3 class="h3 card-title">
            <a href="#"><?= htmlspecialchars($service['title']) ?></a>
        </h3>

        <p class="card-text">
            <?= htmlspecialchars($service['description']) ?>
        </p>

       

    </div>
</li>

<?php endforeach; ?>

          </ul>

        </div>
      </section>


    </article>
<br><br>

<p class="section-subtitle" id="Properties">Properties</p>

  <h2 class="h2 section-title">Featured Listings</h2>

  <ul class="property-list has-scrollbar">
   
    <?php
    $sql = "SELECT 
                properties.*, 
                agents.id AS agent_id, 
                agents.name AS agent_name, 
                agents.image AS agent_image 
            FROM properties 
            LEFT JOIN agents ON properties.agents_id = agents.id";
            
    $q = $conn->prepare($sql);
    $q->execute();
    $properties = $q->fetchAll(PDO::FETCH_ASSOC);     
    
    foreach($properties as $property) {
    ?>
    <li>
      <div class="property-card">

        <figure class="card-banner">
          <a href="property_details.php?id=<?php echo ($property['id']); ?>">
              <img src="./assets/images/<?php echo ($property['image']); ?>" alt="Property Image" class="w-100">
          </a>
          <div class="card-badge green"><?php echo ($property['type']); ?></div>

          <div class="banner-actions">
            <button class="banner-actions-btn" type="button">
              <ion-icon name="location"></ion-icon>
              <address><?php echo ($property['location']); ?></address>
            </button>
          </div>
        </figure>

        <div class="card-content">
          <div class="card-price">
            <strong><?php echo ($property['price']); ?></strong>
          </div>

          <h3 class="h3 card-title">
            <a href="property_details.php?id=<?php echo ($property['id']); ?>">
              <?php echo ($property['title']); ?>
            </a>
          </h3>

          <p class="card-text">
            <?php echo ($property['location']); ?>                  
          </p>

          <ul class="card-list">
            <li class="card-item">
              <strong><?php echo ($property['rooms']); ?></strong>
              <ion-icon name="bed-outline"></ion-icon>
              <span>Bedrooms</span>
            </li>

            <li class="card-item">
              <strong><?php echo ($property['bathrooms']); ?></strong>
              <ion-icon name="man-outline"></ion-icon>
              <span>Bathrooms</span>
            </li>

            <li class="card-item">
              <strong><?php echo ($property['area']); ?></strong>
              <ion-icon name="square-outline"></ion-icon>
              <span>Square Ft</span>
            </li>
          </ul>
        </div>

        <div class="card-footer">
          <div class="card-author">
            <?php if(!empty($property['agent_name'])) { ?>
            <figure class="author-avatar">
              <img src="./assets/images/<?php echo ($property['agent_image']); ?>"
               alt="<?php echo ($property['agent_name']); ?>" class="w-100">
            </figure>

            <div>
              <p class="author-name">
                <a href="detalis_agents.php?id=<?php echo ($property['agent_id']); ?>">
                   <?php echo ($property['agent_name']); ?>
                </a>
              </p>
              <p class="author-title">Estate Agents</p>
            </div>
            <?php } ?>
          </div> 

          <div class="card-footer-actions">
            <a href="detalis_agents.php?id=<?php echo ($property['agent_id']); ?>">
              <button class="card-footer-actions-btn" type="button">
                <ion-icon name="resize-outline"></ion-icon>
              </button>
            </a>
           <?php  
     if (isset($_SESSION['user_id']) || !empty($_SESSION['user_id'])) {?>
<form action="add_cart.php" method="POST" style="display:inline;">
    <input type="hidden" name="id_property" value="<?php echo $property['id']; ?>">
    <input type="hidden" name="id_agents" value="<?php echo $property['agent_id']; ?>">
    <button class="card-footer-actions-btn" type="submit" name="submit">
        <ion-icon name="add-circle-outline"></ion-icon>
    </button>  
</form>

         <?php  } ?>
          </div>

        </div>

      </div>
    </li>
    <?php } ?>
  </ul>
</div>


 </section>


      <!-- 
        - #FEATURES
      -->

      <section class="features">
        <div class="container">

          <p class="section-subtitle">Our Aminities</p>

          <h2 class="h2 section-title">Building Aminities</h2>

          <ul class="features-list">

            <li>
              <a class="features-card">

                <div class="card-icon">
                  <ion-icon name="car-sport-outline"></ion-icon>
                </div>

                <h3 class="card-title">Parking Space</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="water-outline"></ion-icon>
                </div>

                <h3 class="card-title">Swimming Pool</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="shield-checkmark-outline"></ion-icon>
                </div>

                <h3 class="card-title">Private Security</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="fitness-outline"></ion-icon>
                </div>

                <h3 class="card-title">Medical Center</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="library-outline"></ion-icon>
                </div>

                <h3 class="card-title">Library Area</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="bed-outline"></ion-icon>
                </div>

                <h3 class="card-title">King Size Beds</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="home-outline"></ion-icon>
                </div>

                <h3 class="card-title">Smart Homes</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

            <li>
              <a  class="features-card">

                <div class="card-icon">
                  <ion-icon name="football-outline"></ion-icon>
                </div>

                <h3 class="card-title">Kid’s Playland</h3>

                <div class="card-btn">
                  <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>

              </a>
            </li>

          </ul>

        </div>
      </section>




      <!-- 
        - #BLOG
      -->
        <?php
require_once 'db.php';
$stmt = $conn->query("SELECT * FROM blogs ORDER BY id DESC");
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


      <section class="blog" id="blog">
        <div class="container">

          <p class="section-subtitle">News & Blogs</p>

          <h2 class="h2 section-title">Leatest News Feeds</h2>

          <ul class="blog-list has-scrollbar">

  <?php foreach ($blogs as $blog): ?>

    <li>
      <div class="blog-card">

        <figure class="card-banner">
          <img src="./assets/images/<?= htmlspecialchars($blog['image']) ?>"
               alt="<?= htmlspecialchars($blog['title']) ?>"
               class="w-100">
        </figure>

        <div class="blog-content">

          <div class="blog-content-top">

            <ul class="card-meta-list">

              <li>
                <a href="#" class="card-meta-link">
                  <ion-icon name="person"></ion-icon>
                  <span>by: <?= htmlspecialchars($blog['author']) ?></span>
                </a>
              </li>

            </ul>

            <h3 class="h3 blog-title">
              <a href="./blog-details.php?id=<?= $blog['id'] ?>">
    <?= htmlspecialchars($blog['title']) ?>
</a>
            </h3>

          </div>

          <div class="blog-content-bottom">

            <div class="publish-date">
              <ion-icon name="calendar"></ion-icon>

              <time>
                <?= htmlspecialchars($blog['created_at']) ?>
              </time>
            </div>

            <a href="blog-details.php?id=<?= $blog['id'] ?>" class="read-more-btn">
    Read More
</a>

          </div>

        </div>

      </div>
    </li>

  <?php endforeach; ?>

</ul>
        </div>
      </section>





    </article>
  </main>

 <?php include("footer.php");?>


</body>

</html>