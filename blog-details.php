<?php
require_once 'db.php';

$id = $_GET['id'] ?? 1;

$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    die("المقال غير موجود");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= htmlspecialchars($blog['title']) ?> - Homeverse</title>

  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <link rel="stylesheet" href="./assets/css/style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link
    href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap"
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
              <a href="./index.html" class="navbar-link">Home</a>
            </li>

            <li>
              <a href="./about.php" class="navbar-link">About</a>
            </li>

            <li>
              <a href="./service.php" class="navbar-link">Service</a>
            </li>

            <li>
              <a href="./index.html#property" class="navbar-link">Property</a>
            </li>

            <li>
              <a href="./blog.php" class="navbar-link">Blog</a>
            </li>

            <li>
              <a href="./contact.php" class="navbar-link">Contact</a>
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

        <button class="header-bottom-actions-btn"
                data-nav-open-btn
                aria-label="Open Menu">
          <ion-icon name="menu-outline"></ion-icon>
          <span>Menu</span>
        </button>

      </div>

    </div>
  </div>

</header>


<main>

  <article>

    <section class="blog" style="padding-top: 120px;">

      <div class="container">

        <p class="section-subtitle">News & Blogs</p>

        <h1 class="h2 section-title">
          <?= htmlspecialchars($blog['title']) ?>
        </h1>


        <div class="blog-card">

          <figure class="card-banner">

            <img
              src="./assets/images/<?= htmlspecialchars($blog['image']) ?>"
              alt="<?= htmlspecialchars($blog['title']) ?>"
              class="w-100">

          </figure>


          <div class="blog-content">

            <div class="blog-content-top">

              <ul class="card-meta-list">

                <li>
                  <span class="card-meta-link">
                    <ion-icon name="person"></ion-icon>

                    <span>
                      by: <?= htmlspecialchars($blog['author']) ?>
                    </span>
                  </span>
                </li>

                <li>
                  <span class="card-meta-link">
                    <ion-icon name="calendar"></ion-icon>

                    <span>
                      <?= htmlspecialchars($blog['created_at']) ?>
                    </span>
                  </span>
                </li>

              </ul>


              <h2 class="h3 blog-title">
                <?= htmlspecialchars($blog['title']) ?>
              </h2>


              <p class="card-text" style="margin-top: 20px;">
                <?= nl2br(htmlspecialchars($blog['content'])) ?>
              </p>

            </div>

          </div>

        </div>


        <div style="margin-top: 30px;">

          <a href="index.php" class="btn">
            ← Back to Blogs
          </a>

        </div>

      </div>

    </section>

  </article>

</main>


<footer class="footer">

  <div class="footer-bottom">

    <div class="container">

      <p class="copyright">
        &copy; 2022 Homeverse. All Rights Reserved
      </p>

    </div>

  </div>

</footer>


<script src="./assets/js/script.js"></script>

<script type="module"
  src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
</script>

<script nomodule
  src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
</script>

</body>
</html>