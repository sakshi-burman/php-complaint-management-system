<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | Raise Your Complaint | We Listen, We Resolve</title>
  <link rel="stylesheet" href="home.css" />
</head>

<body>
 <?php include('header.php'); ?>

  <div class="slider">
    <div class="slides" id="slides">
      <div class="slide"><img src="a3.png" alt="Image 3"></div>
      <div class="slide"><img src="3.jpg" alt="Image 1"></div>
      <div class="slide"><img src="2.jpg" alt="Image2"></div>
      <div class="slide"><img src="a1.png" alt="Image 3"></div>
      <div class="slide"><img src="a2.png" alt="Image 3"></div>
    </div>

    <button class="btn" id="prev">&#10094;</button>
    <button class="btn" id="next">&#10095;</button>
  </div>

  <script>
    const slides = document.getElementById('slides');
    const totalSlides = document.querySelectorAll('.slide').length;
    let index = 0;

    document.getElementById('next').addEventListener('click', nextSlide);
    document.getElementById('prev').addEventListener('click', prevSlide);

    function showSlide() {
      slides.style.transform = `translateX(-${index * 100}%)`;
    }

    function nextSlide() {
      index = (index + 1) % totalSlides;
      showSlide();
    }

    function prevSlide() {
      index = (index - 1 + totalSlides) % totalSlides;
      showSlide();
    }

    setInterval(nextSlide, 3000);
  </script>

<section>
    <h2>Welcome to Complaint Management System</h2>
    <p>This system allows users to register their complaints online and track their resolution easily.</p>
    <br>
   <button onclick="window.location.href='2.php'">Register Complaint</button>
   <button onclick="window.location.href='3.php'">Check Status</button>
</section>

<br><br><br>

<?php include('footer1.php'); ?>
</body>
</html>
