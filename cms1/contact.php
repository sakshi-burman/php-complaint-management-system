<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | Contact Us</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      background: #f4f6f8;
      font-family: Arial, sans-serif;
      padding: 40px 0;
    }

    section {
      width: 90%;
      max-width: 800px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      font-size: 28px;
      color: #1a73e8;
      margin-bottom: 10px;
    }

    p {
      font-size: 18px;
      margin-bottom: 10px;
    }

    iframe {
      width: 100%;
      height: 350px;
      border: 0;
      border-radius: 10px;
    }
    .social-container {
      margin-top: 25px;
    }

    .social-title {
      font-size: 24px;
      color: #333;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .social-icons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .icon-box {
      width: 70px;
      height: 70px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: 0.3s;
      cursor: pointer;
    }

    .icon-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }

    .icon-box img {
      width: 35px;
      height: 35px;
    }
  </style>

</head>
<body>
<?php include('header.php'); ?>
<section>
<br>
  <h2>Contact Us</h2>
  <p>📧 Email: support@complaintsystem.com</p>
  <p>📞 Phone: +91 98765 43210</p>

  <br>
  <h2>Locate Us</h2>
<br>
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117371.06201486812!2d79.88635096936578!3d23.175831479162053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3981ae1a0fb6a97d%3A0x44020616bc43e3b9!2sJabalpur%2C%20Madhya%20Pradesh!5e0!3m2!1sen!2sin!4v1762939267163!5m2!1sen!2sin"
    allowfullscreen="" loading="lazy"></iframe>

  <!-- Social Icons -->
  <div class="social-container">
    <h2>Connect With Us</h2>
<br><br>
    <div class="social-icons">

      <div class="icon-box">
	<a href="https://www.facebook.com/profile.php?id=100071175339116" class="facebook" target="_blank" rel="noopener">
       <img src="fb.png" alt="Facebook">
	</a>
      </div>

      <div class="icon-box">
	<a href="https://www.instagram.com/here_me_sakshi_?igsh=ejA5MTNxNzRuamJj" class="instagram" target="_blank" rel="noopener">
        <img src="ig.PNG" alt="Instagram">
	</a>
      </div>

      <div class="icon-box">
	<a href="https://x.com/sakshi_burman_" class="twitter" target="_blank" rel="noopener">
        <img src="tw.png" alt="Twitter">
	</a>
      </div>

      <div class="icon-box">
	<a href="https://web.whatsapp.com/" target="_blank" rel="noopener">
        <img src="wp.jpg" alt="WhatsApp">
	</a>
      </div>

      <div class="icon-box">
	<a href="mailto:sakshiburman15@gmail.com" target="_blank" rel="noopener">
        <img src="gm.png" alt="Gmail">
	</a>
      </div>
    </div>
  </div>
</section>
<?php include('contactform.php'); ?>
<?php include('footer1.php'); ?>
</body>
</html>
