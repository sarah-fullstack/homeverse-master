<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>About Us - Homeverse</title>

  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <link rel="stylesheet" href="./assets/css/style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Nunito+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet">

</head>

<body>


  <header class="header" data-header>

    <div class="overlay" data-overlay></div>

    <div class="header-top">
      <div class="container">

        <ul class="header-top-list">

          <li>
            <a href="mailto:info@homeverse.com" class="header-top-link">
              <ion-icon name="mail-outline"></ion-icon>
              <span>info@homeverse.com</span>
            </a>
          </li>

          <li>
            <a href="#" class="header-top-link">
              <ion-icon name="location-outline"></ion-icon>
              <address>15/A, Nest Tower, NYC</address>
            </a>
          </li>

        </ul>

        <div class="wrapper">

          <ul class="header-top-social-list">

            <li>
              <a href="#" class="header-top-social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="header-top-social-link">
                <ion-icon name="logo-twitter"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="header-top-social-link">
                <ion-icon name="logo-instagram"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="header-top-social-link">
                <ion-icon name="logo-pinterest"></ion-icon>
              </a>
            </li>

          </ul>

          <button class="header-top-btn">Add Listing</button>

        </div>

      </div>
    </div>

    <div class="header-bottom">
      <div class="container">

        <a href="./index.html" class="logo">
          <img src="./assets/images/logo.png" alt="Homeverse logo">
        </a>

        <nav class="navbar" data-navbar>

          <div class="navbar-top">

            <a href="./index.html" class="logo">
              <img src="./assets/images/logo.png" alt="Homeverse logo">
            </a>

            <button class="nav-close-btn" data-nav-close-btn aria-label="Close Menu">
              <ion-icon name="close-outline"></ion-icon>
            </button>

          </div>

          <div class="navbar-bottom">

            <ul class="navbar-list">

              <li>
                <a href="./index.html" class="navbar-link" data-nav-link>
                  Home
                </a>
              </li>

              <li>
                <a href="./about.php" class="navbar-link" data-nav-link>
                  About
                </a>
              </li>

              <li>
                <a href="./service.php" class="navbar-link" data-nav-link>
                  Service
                </a>
              </li>

              <li>
                <a href="./index.html#property" class="navbar-link" data-nav-link>
                  Property
                </a>
              </li>

              <li>
                <a href="./blog.php" class="navbar-link" data-nav-link>
                  Blog
                </a>
              </li>

              <li>
                <a href="./contact.php">
                  Contact
                </a>
              </li>

            </ul>

          </div>

        </nav>

        <div class="header-bottom-actions">

          <button class="header-bottom-actions-btn" aria-label="Search">
            <ion-icon name="search-outline"></ion-icon>
            <span>Search</span>
          </button>

          <button class="header-bottom-actions-btn" aria-label="Profile">
            <ion-icon name="person-outline"></ion-icon>
            <span>Profile</span>
          </button>

          <button class="header-bottom-actions-btn" aria-label="Cart">
            <ion-icon name="cart-outline"></ion-icon>
            <span>Cart</span>
          </button>

          <button class="header-bottom-actions-btn" data-nav-open-btn aria-label="Open Menu">
            <ion-icon name="menu-outline"></ion-icon>
            <span>Menu</span>
          </button>

        </div>

      </div>
    </div>

  </header>



  <main>


    <section class="about" id="about">
      <div class="container">

        <figure class="about-banner">
          <img src="./assets/images/about-banner-1.png" alt="House interior">

          <img src="./assets/images/about-banner-2.jpg" alt="House interior" class="abs-img">
        </figure>

        <div class="about-content">

          <p class="section-subtitle">About Us</p>

          <h2 class="h2 section-title">
            The Leading Real Estate Rental Marketplace.
          </h2>

          <p class="about-text">
            Over 39,000 people work for us in more than 70 countries all over the world.
            This breadth of global coverage, combined with specialist services,
            ensures that our clients receive the highest quality service.
          </p>

          <ul class="about-list">

            <li class="about-item">
              <div class="about-item-icon">
                <ion-icon name="home-outline"></ion-icon>
              </div>

              <p class="about-item-text">
                Smart Home Design
              </p>
            </li>

            <li class="about-item">
              <div class="about-item-icon">
                <ion-icon name="leaf-outline"></ion-icon>
              </div>

              <p class="about-item-text">
                Beautiful Scene Around
              </p>
            </li>

            <li class="about-item">
              <div class="about-item-icon">
                <ion-icon name="wine-outline"></ion-icon>
              </div>

              <p class="about-item-text">
                Exceptional Lifestyle
              </p>
            </li>

            <li class="about-item">
              <div class="about-item-icon">
                <ion-icon name="shield-checkmark-outline"></ion-icon>
              </div>

              <p class="about-item-text">
                Complete 24/7 Security
              </p>
            </li>

          </ul>

          <p class="callout">
            "We provide the best real estate services to help you find
            your dream home and make the right property decisions."
          </p>

          <a href="./contact.php" class="btn">
            Contact Us
          </a>

        </div>

      </div>
    </section>

  </main>



  <!-- FOOTER -->

  <footer class="footer">

    <div class="footer-top">
      <div class="container">

        <div class="footer-brand">

          <a href="./index.html" class="logo">
            <img src="./assets/images/logo-light.png" alt="Homeverse logo">
          </a>

          <p class="footer-text">
            Homeverse is a modern real estate platform that helps you
            find the perfect property with ease.
          </p>

          <ul class="contact-list">

            <li>
              <a href="#" class="contact-link">
                <ion-icon name="location-outline"></ion-icon>
                <address>15/A, Nest Tower, NYC</address>
              </a>
            </li>

            <li>
              <a href="tel:+1234567890" class="contact-link">
                <ion-icon name="call-outline"></ion-icon>
                <span>+123 456 7890</span>
              </a>
            </li>

            <li>
              <a href="mailto:contact@homeverse.com" class="contact-link">
                <ion-icon name="mail-outline"></ion-icon>
                <span>contact@homeverse.com</span>
              </a>
            </li>

          </ul>

          <ul class="social-list">

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-twitter"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-linkedin"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-instagram"></ion-icon>
              </a>
            </li>

          </ul>

        </div>


        <div class="footer-link-box">

          <ul class="footer-list">

            <li>
              <p class="footer-list-title">Company</p>
            </li>

            <li>
              <a href="./about.php" class="footer-link">
                About
              </a>
            </li>

            <li>
              <a href="./service.php" class="footer-link">
                Services
              </a>
            </li>

            <li>
              <a href="./blog.php" class="footer-link">
                Blog
              </a>
            </li>

            <li>
              <a href="./contact.php" class="footer-link">
                Contact
              </a>
            </li>

          </ul>


          <ul class="footer-list">

            <li>
              <p class="footer-list-title">Support</p>
            </li>

            <li>
              <a href="#" class="footer-link">FAQ</a>
            </li>

            <li>
              <a href="#" class="footer-link">Privacy Policy</a>
            </li>

            <li>
              <a href="#" class="footer-link">Terms & Conditions</a>
            </li>

          </ul>

        </div>

      </div>
    </div>


    <div class="footer-bottom">
      <div class="container">

        <p class="copyright">
          &copy; 2026 Homeverse. All Rights Reserved
        </p>

      </div>
    </div>

  </footer>



  <!-- custom js link -->
  <script src="./assets/js/script.js"></script>

  <!-- ionicon link -->
  <script type="module"
    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
  </script>

  <script nomodule
    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
  </script>

</body>

</html>