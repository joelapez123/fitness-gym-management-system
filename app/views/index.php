<?php
// index.php
session_start();
$page_title = "FitnessGym - Home";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title><?php echo $page_title; ?></title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css?family=Baloo+Chettan|Dosis:400,600,700|Poppins:400,600,700&display=swap" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>
<body>
  <div class="hero_area">
    <?php include 'header.php'; ?>
    <button class="navbar-toggler" type="button" data-toggle="collapse" 
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>  
    </div> 
       
  <!-- about section -->
  <section class="about_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>About FitnessGym</h2>
      </div>
      <div class="box">
        <div class="img-box">
          <img src="images/about-img.png" alt="">
        </div>
        <div class="detail-box">
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
          <a href="about.php">Read More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- service section (small preview) -->
  <section class="service_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>Our Services</h2>
      </div>
      <div class="service_container">
        <div class="box">
          <img src="images/s-1.jpg" alt="">
          <h6>CROSSFIT TRAINING</h6>
        </div>
        <div class="box">
          <img src="images/s-2.jpg" alt="">
          <h6>FITNESS</h6>
        </div>
        <!-- ... add more ... -->
      </div>
      <div style="text-align:center; margin-top:30px;">
        <a href="services.php" class="btn btn-primary">View All Services</a>
      </div>
    </div>
  </section>

  <!-- You can keep adding other sections: why choose us, testimonials, contact... -->

  <?php include 'footer.php'; ?>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>
</html>