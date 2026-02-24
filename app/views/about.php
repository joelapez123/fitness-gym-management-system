<?php
// about.php
session_start();
$page_title = "FitnessGym - About Us";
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
<body class="sub_page about_page">

  <?php include 'header.php'; ?>

  <section class="slider_section position-relative">
    <div class="container">
      <div class="custom_nav2">
      </div>
    </div>
  </section>

  <!-- about section -->
  <section class="about_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>About FitnessGym</h2>
      </div>
      <div class="box">
        <div class="img-box">
          <img src="images/about-img.png" alt="FitnessGym team training">
        </div>
        <div class="detail-box">
          <p>
            FitnessGym was founded in 2015 with one simple mission: to help people of all ages and fitness levels 
            achieve their health and wellness goals in a supportive, motivating environment.
          </p>
          <p>
            Our state-of-the-art facility features modern equipment, group classes, personal training, 
            and nutrition guidance — all led by certified professionals who genuinely care about your progress.
          </p>
          <a href="contact.php">Get in Touch →</a>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>
</html>