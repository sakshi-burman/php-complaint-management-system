<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" sizes="32x32" href="c.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | About Us</title>
  <link rel="stylesheet" href="style2.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
setInterval(function() {
    let first = $('.notice-list li:first');
    first.animate({marginTop: "-30px"}, 600, function() {
        first.remove().appendTo('.notice-list');
        first.css({marginTop: "0px"});
    });
}, 2000);
</script>

</head>

<body>

<?php include('header.php'); ?>

<video src="22.mp4" autoplay loop muted playsinline style="width:100%; max-width:1300px; height:auto; display:block; margin:20px auto; border-radius:15px;"></video>

<div class="container">

  <!-- Features -->
  <div class="box">
    <div class="header blue">
      <i class="fas fa-calendar-check"></i> Our Key Features
    </div>

    <div class="content">
      <div class="notice-box">
        <ul class="notice-list">
          <li><i class="fa-solid fa-check-square"></i> Easy complaint registration</li>
          <li><i class="fa-solid fa-check-square"></i> Track complaint status anytime</li>
          <li><i class="fa-solid fa-check-square"></i> Secure data handling</li>
          <li><i class="fa-solid fa-check-square"></i> Quick response & resolution</li>
          <li><i class="fa-solid fa-check-square"></i> Admin review & updates</li>
           <li><i class="fa-solid fa-check-square"></i> Easy complaint registration</li>
          <li><i class="fa-solid fa-check-square"></i> Track complaint status anytime</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Distinctiveness -->
  <div class="box">
    <div class="header red">
      <i class="fas fa-clipboard-list"></i> WHAT MAKES US DIFFERENT </div>
    <div class="coming">Fast Complaint Processing</div>
 <div class="coming">Transparent Status Tracking</div>
<div class="coming"> User–Friendly Dashboard</div>
<div class="coming"> Secure Data Management</div>
<div class="coming"> 24×7 Complaint Submission</div>
<div class="coming"> Admin-Based Status Updates</div>
<div class="coming"> Automated Notifications</div>
  </div>

  <!-- Important Links -->
  <div class="box">
    <div class="header blue">
      <i class="fa-solid fa-link"></i> IMPORTANT LINKS
    </div>

    <div class="content">
      <ul>
       <a href="2.php"><li><i class="fa-solid fa-file"></i> Register a Complaint</li></a>
       <a href="3.php"><li><i class="fa-solid fa-file"></i>Track Complaint Status</li></a>
        <a href="loginform.php"><li><i class="fa-solid fa-user"></i> Admin Login</li></a>
        <a href="contact.php"><li><i class="fa-solid fa-file"></i> User Help Center</li></a>
        <a href="privacypolicy.php"><li><i class="fa-solid fa-file"></i> Privacy Policy</li></a>
        <a href="terms.php"><li><i class="fa-solid fa-file"></i> Terms & Conditions</li></a>
	<a href="contact.php"><li><i class="fa-solid fa-file"></i> Contact Support</li></a>
      </ul>
    </div>
  </div>
</div>
<?php include('footer1.php'); ?>
</body>
</html>
