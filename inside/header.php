<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Suriya </title>
  <link rel="shortcut icon" href="assets/img/surya-fav-icon.png" type="image/x-icon">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <!-- Bootstrap Icons CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">

  <!-- Owl Carousel CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    rel="stylesheet">


  <!-- Fancybox CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet">

  <!-- GLightbox CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/slider.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/media.css">
  <link rel="stylesheet" href="assets/css/animited.css">


</head>

<body>


  <?php
  // Get current page filename
  $currentPage = basename($_SERVER['PHP_SELF']);
  ?>

  <header>
    <div class="header1">

      <!-- ================= DESKTOP NAVBAR ================= -->
      <nav class="navbar navbar-expand-lg navbar-light d-none d-lg-block">
        <div class="container px-0">

          <!-- LOGO -->
          <!-- <a class="navbar-brand" href="index.php">
            <img src="assets/img/surya logo.jpg" alt="Logo" class="logo">
          </a> -->

          <!-- MENU -->
          <div class="collapse navbar-collapse" id="navbarSupportedContent">

          </div>




          <!-- DESKTOP TOGGLER -->
          <button class="navbar-toggler ms-3" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mainOffcanvas">
            <i class="fa-solid fa-bars"></i>
          </button>

        </div>
      </nav>

      <!-- ================= MOBILE NAVBAR ================= -->
      <nav class="navbar navbar-light d-lg-none">
        <div class="container-fluid">

          <!-- LOGO -->
          <!-- <a class="navbar-brand" href="index.php">
            <img src="assets/img/a (1).png" alt="Logo" width="120">
          </a> -->

          <!-- MOBILE TOGGLER -->
          <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mainOffcanvas">
            <i class="fa-solid fa-bars"></i>
          </button>

        </div>
      </nav>

    </div>
  </header>

  <div class="offcanvas offcanvas-end" tabindex="-1" id="mainOffcanvas">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">
        Menu
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

      <ul class="navbar-nav">

        <li class="nav-item">
          <a href="index.php" class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">
            <span class="nav-btn-spacer">Home</span>
            <span class="nav-btn-text">Home</span>
            <span class="nav-btn-text-hover">Home</span>
          </a>
        </li>

        <li class="nav-item">
          <a href="about.php" class="nav-link <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>">
            <span class="nav-btn-spacer">About Us</span>
            <span class="nav-btn-text">About Us</span>
            <span class="nav-btn-text-hover">About Us</span>
          </a>
        </li>

        <li class="nav-item dropdown">
          <a href="#"
            class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['residential.php', 'commercial.php']) ? 'active' : ''; ?>"
            data-bs-toggle="dropdown"
            aria-expanded="false">

            <span class="nav-btn-spacer">Projects</span>
            <span class="nav-btn-text">Projects</span>
            <span class="nav-btn-text-hover">Projects</span>

          </a>

          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'residential.php') ? 'active' : ''; ?>"
                href="residential.php">Residential</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'commercial.php') ? 'active' : ''; ?>"
                href="commercial.php">Commercial</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'ultra-luxury.php') ? 'active' : ''; ?>"
                href="ultra-luxury.php">Ultra Luxury Residences</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'retail.php') ? 'active' : ''; ?>"
                href="retail.php">Retail</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'warehouse.php') ? 'active' : ''; ?>"
                href="warehouse.php">Warehouse</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'land.php') ? 'active' : ''; ?>"
                href="land.php">Land</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'invest.php') ? 'active' : ''; ?>"
                href="invest.php">Investment</a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'resale.php') ? 'active' : ''; ?>"
                href="resale.php">Resale</a>
            </li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a href="#"
            class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['service-residential.php', 'service-commercial.php']) ? 'active' : ''; ?>"
            data-bs-toggle="dropdown"
            aria-expanded="false">

            <span class="nav-btn-spacer">Service</span>
            <span class="nav-btn-text">Service</span>
            <span class="nav-btn-text-hover">Service</span>

          </a>

          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'realstate.php') ? 'active' : ''; ?>"
                href="realstate.php">
                Realestate Consultation
              </a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'property-finance.php') ? 'active' : ''; ?>"
                href="property-finance.php">
                Property Finance
              </a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'legal.php') ? 'active' : ''; ?>"
                href="legal.php">
                Legal Services
              </a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'vastu.php') ? 'active' : ''; ?>"
                href="vastu.php">
                Vaastu Consultation
              </a>
            </li>
            <li>
              <a class="dropdown-item <?php echo ($currentPage == 'interior.php') ? 'active' : ''; ?>"
                href="interior.php">
                Interior Décor
              </a>
            </li>
          </ul>

        <li class="nav-item">
          <a href="gallery.php" class="nav-link <?php echo ($currentPage == 'gallery.php') ? 'active' : ''; ?>">
            <span class="nav-btn-spacer">Gallery</span>
            <span class="nav-btn-text">Gallery</span>
            <span class="nav-btn-text-hover">Gallery</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="career.php" class="nav-link <?php echo ($currentPage == 'career.php') ? 'active' : ''; ?>">
            <span class="nav-btn-spacer">Career</span>
            <span class="nav-btn-text">Career</span>
            <span class="nav-btn-text-hover">Career</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">
            <span class="nav-btn-spacer">Contact</span>
            <span class="nav-btn-text">Contact</span>
            <span class="nav-btn-text-hover">Contact</span>
          </a>
        </li>
        </li>


      </ul>
    </div>
  </div>


  <div class="clr"></div>
  <div class="head"></div>