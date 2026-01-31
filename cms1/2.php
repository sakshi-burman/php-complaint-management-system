<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | Register Complaint</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 <?php include('header.php'); ?>
  <section>
    <h2 class="animated-border">Register Your Complaint</h2><br>
    <form method="post">
      <input type="text" placeholder="Complaint Number" name="t1" required>
      <input type="text" placeholder="Full Name" name="t2" required>
      <input type="tel" placeholder="Phone Number" pattern="[0-9]{10}" name="t3" required>
      <input type="email" placeholder="Email Address" name="t4" required>
      <select type="text" name="t5" required>
        <option value="">Select Complaint Type</option>
        <option>Service Issue</option>
        <option>Delay</option>
        <option>Payment Issues</option>
        <option>Other</option>
      </select>
      <textarea rows="4" maxlength="200" placeholder="Describe your complaint" name="t6" required></textarea>
      <button type="submit" value="save" name="b1">Submit Complaint</button>
    </form>
  </section>
<?php

if(isset($_POST["b1"]))
{
    $link = mysqli_connect("localhost","root","");
    mysqli_select_db($link,"db1");

    $a = $_POST["t1"];
    $b = $_POST["t2"];
    $c = $_POST["t3"];
    $d = $_POST["t4"];
    $e = $_POST["t5"];
    $f = $_POST["t6"];

    $query = "INSERT INTO record4(complaintnumber,fullname,phonenumber,email,complainttype,describecomplaint) 
              VALUES ('$a','$b','$c','$d','$e','$f')";

    mysqli_query($link, $query);

  echo "<p style='
  font-size: 28px;
  font-weight: bold;
  color: #0a8a25;
  text-align:center;
  margin-top:20px;
'>
  ✔ Complaint Submitted Successfully!
</p>";
}
?>
<?php include('footer1.php'); ?>
  </body>
</html>
