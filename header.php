
 <?php  
 session_start();
 include_once("db.php"); 

 ?>
 <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homeverse - Find your dream house</title>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
</head>
  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>

    <div class="overlay" data-overlay></div>

    <div class="header-top">
      <div class="container">

        <ul class="header-top-list">

        
         

        </ul>

        <div class="wrapper">
          <ul class="header-top-social-list">

          </ul>
    <?php 
          if (isset($_SESSION["agents_id"]) || !empty($_SESSION['agents_id'])) {?>
    <a href="add__form_property.php"> <button class="header-top-btn">Add Listing</button>
</a>
   <?php } ?>
    <?php 
       if ( isset($_SESSION["agents_id"]) || isset( $_SESSION["user_id"] )) {?>
 <a href="logout.php"> <button class="header-top-btn">Logout</button>
</a>
   <?php } ?>

<?php if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] == "admin") { ?>
<a href="admin-dashboard.php"><button class="header-top-btn">Back to dashboard</button></a>
<?php } ?>

</div>

      </div>
    </div>

    <div class="header-bottom">
      <div class="container">

        <a href="#" class="logo">
          <img src="./assets/images/logo.png" alt="Homeverse logo">
        </a>

        <nav class="navbar" data-navbar>

          <div class="navbar-top">

            <a href="#" class="logo">
              <img src="./assets/images/logo.png" alt="Homeverse logo">
            </a>

            <button class="nav-close-btn" data-nav-close-btn aria-label="Close Menu">
              <ion-icon name="close-outline"></ion-icon>
            </button>

          </div>

          <div class="navbar-bottom">
            <ul class="navbar-list">

              <li>
                <a href="index.php" class="navbar-link" data-nav-link>Home</a>
              </li>

              <li>
                <a href="#about" class="navbar-link" data-nav-link>About</a>
              </li>

              <li>
                <a href="#service" class="navbar-link" data-nav-link>Service</a>
              </li>

              <li>
                <a href="#Properties" class="navbar-link" data-nav-link>Property</a>
              </li>

              <li>
                <a href="#blog" class="navbar-link" data-nav-link>Blog</a>
              </li>

              <li>
                <a href="./contact.php" class="navbar-link" data-nav-link>Contact</a>
              </li>

            </ul>
          </div>

        </nav>

        <div class="header-bottom-actions">
      
          <?php   if (isset($_SESSION['user_id']) || !empty($_SESSION['user_id']) ) {?>
<a href="profile.php?id=<?php echo $_SESSION['user_id'] ?>"> <button class="header-bottom-actions-btn" aria-label="Profile">
            <ion-icon name="person-outline"></ion-icon>
                    </a>

            <span>Profile</span>
          </button>
                  <?php } ?>

          <?php 
     if (isset($_SESSION['user_id']) || !empty($_SESSION['user_id'])) {?>
  <a href="cart.php?id=<?php echo $_SESSION['user_id']?>">
<button class="header-bottom-actions-btn" aria-label="Cart">
            <ion-icon name="cart-outline"></ion-icon>
</a>
            <span>Cart</span>
          </button>
      
         <?php } ?>
         
 <button class="header-bottom-actions-btn" data-nav-open-btn aria-label="Open Menu">
            <ion-icon name="menu-outline"></ion-icon>
            <span>Menu</span>
          </button>

  

        </div>

      </div>
    </div>

  </header>







  <main>
    <article>

      <!-- 
        - #HERO
      -->

      



