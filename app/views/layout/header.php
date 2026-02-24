<<?php
// header.php
// This file contains the top bar + main navigation
?>

<!-- header section -->
<header class="header_section">
  <div class="container">
    <nav class="navbar navbar-expand-lg custom_nav-container">
      <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="FitnessGym Logo" />
        <span>FitnessGym</span>
      </a>

      <div class="contact_nav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="contact.php">
              <img src="images/location.png" alt="Location" />
              <span>Location</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">
              <img src="images/call.png" alt="Phone" />
              <span>Call : +63 917 123 4567</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">
              <img src="images/envelope.png" alt="Email" />
              <span>info@fitnessgym.ph</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</header>
<!-- end header section -->

<!-- slider / secondary nav section (used on all pages) -->
<section class="slider_section position-relative">
  <div class="container">
    <div class="custom_nav2">
      <nav class="navbar navbar-expand-lg custom_nav-container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" 
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <div class="d-flex flex-column flex-lg-row align-items-center">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="index.php">Home</a>
              </li>
              <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="about.php">About</a>
              </li>
              <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="services.php">Services</a>
              </li>
              <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="contact.php">Contact Us</a>
              </li>
              <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                  <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="logout.php">Logout</a>
                </li>
              <?php else: ?>
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'login.php' ? 'active' : ''; ?>">
                  <a class="nav-link" href="login.php">Login</a>
                </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </nav>
    </div>
    </div>
      </div>
</section>
<!-- end secondary nav / slider placeholder -->