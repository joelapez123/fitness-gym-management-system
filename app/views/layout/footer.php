<?php
// footer.php
?>

<!-- info section -->
<section class="info_section layout_padding2-top">
  <div class="container">
    <div class="info_form">
      <h4>Our Newsletter</h4>
      <form action="">
        <input type="email" placeholder="Enter your email" required>
        <div class="d-flex justify-content-end">
          <button type="submit">subscribe</button>
        </div>
      </form>
    </div>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <h6>About FitnessGym</h6>
        <p>
          We help people in Cebu and beyond reach their fitness goals with modern equipment, 
          expert trainers, and a motivating community atmosphere.
        </p>
      </div>

      <div class="col-md-2 offset-md-1">
        <h6>Menus</h6>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php">Dashboard</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-md-3">
        <h6>Useful Links</h6>
        <ul>
          <li><a href="#">Membership Plans</a></li>
          <li><a href="#">Class Schedule</a></li>
          <li><a href="#">Trainer Profiles</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>

      <div class="col-md-3">
        <h6>Contact Us</h6>
        <div class="info_link-box">
          <a href="#">
            <img src="images/location-white.png" alt="Location" />
            <span>2nd Floor, Mango Square, Cebu City</span>
          </a>
          <a href="#">
            <img src="images/call-white.png" alt="Phone" />
            <span>+63 917 123 4567</span>
          </a>
          <a href="#">
            <img src="images/mail-white.png" alt="Email" />
            <span>info@fitnessgym.ph</span>
          </a>
        </div>

        <div class="info_social mt-4">
          <a href="#"><img src="images/facebook-logo-button.png" alt="Facebook"></a>
          <a href="#"><img src="images/twitter-logo-button.png" alt="Twitter"></a>
          <a href="#"><img src="images/linkedin.png" alt="LinkedIn"></a>
          <a href="#"><img src="images/instagram.png" alt="Instagram"></a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end info section -->

<!-- footer section -->
<section class="container-fluid footer_section">
  <p>
    © <?php echo date("Y"); ?> All Rights Reserved | FitnessGym Cebu<br>
    Design inspired by <a href="https://html.design/" target="_blank">Free HTML Templates</a>
  </p>
</section>
<!-- end footer section -->

<!-- Scripts -->
<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/bootstrap.js"></script>