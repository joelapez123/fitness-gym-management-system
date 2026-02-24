<?php
// contact.php
session_start();
$page_title = "FitnessGym - Contact Us";

// Very basic form handling example (you would normally use proper validation + backend processing)
$form_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) > 2 && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($message) > 10) {
        // In real project: send email, save to database, etc.
        $form_message = "Thank you! Your message has been sent. We'll get back to you soon.";
    } else {
        $form_message = "Please fill in all fields correctly.";
    }
}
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
  </section>

  <!-- contact section -->
  <section class="contact_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2><span>Get In Touch</span></h2>
      </div>

      <?php if ($form_message): ?>
        <div style="text-align:center; padding:15px; margin:20px 0; background:#222; border-radius:8px; color:<?php echo strpos($form_message,'Thank')===0?'#2ecc71':'#e74c3c'; ?>">
          <?php echo htmlspecialchars($form_message); ?>
        </div>
      <?php endif; ?>

      <div class="layout_padding2-top">
        <div class="row">
          <div class="col-md-6">
            <form method="post">
              <div class="contact_form-container">
                <div>
                  <input type="text" name="name" placeholder="Name" required />
                  <input type="email" name="email" placeholder="Email" required />
                  <input type="text" name="phone" placeholder="Phone Number" />
                  <input type="text" name="message" placeholder="Message" style="height:120px;" required />
                  <div class="mt-5">
                    <button type="submit">Send</button>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="col-md-6">
            <div class="map_container">
              <div class="map-responsive">
                <!-- You should change this to your actual gym location -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.748!2d123.885!3d10.315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDE4JzU0LjAiTiAxMjPCsDUzJzA2LjAiRQ!5e0!3m2!1sen!2sph!4v1690000000000" 
                        width="600" height="450" style="border:0; width:100%; height:100%;" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>
</html>