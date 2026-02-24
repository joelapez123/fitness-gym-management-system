<?php
// services.php
session_start();
$page_title = "FitnessGym - Services";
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
<body class="sub_page">

  <?php include 'header.php'; ?>

  <section class="slider_section position-relative">
    <div class="container">
      <div class="custom_nav2">
      </div>
    </div>
  </section>

  <!-- service section -->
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
        <div class="box">
          <img src="images/s-3.jpg" alt="">
          <h6>DYNAMIC STRENGTH TRAINING</h6>
        </div>
        <div class="box">
          <img src="images/s-4.jpg" alt="">
          <h6>HEALTH</h6>
        </div>
        <div class="box">
          <img src="images/s-5.jpg" alt="">
          <h6>WORKOUT</h6>
        </div>
        <div class="box">
          <img src="images/s-6.jpg" alt="">
          <h6>STRATEGIES</h6>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>
</html>