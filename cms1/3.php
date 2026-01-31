<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | Check Complaint Status</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 <?php include('header.php'); ?>
    <section>
    <h2>Check Your Complaint Status</h2>
    <form method="post">
      <input type="text" name="a4" placeholder="Enter Complaint Number" required>
      <button type="submit" name="b1">Check Status</button>
    </form>
    <br>
    </section>
<?php
// SHOW (Full-Width Formal Receipt With Theme)
if (isset($_POST["b1"])) {
    $link = mysqli_connect("localhost", "root", "");
    mysqli_select_db($link, "db1");

    $seldata = $_POST["a4"];
    $query = "SELECT * FROM record3 WHERE complaintnumber='$seldata'";
    $data = mysqli_query($link, $query);
    $result = mysqli_fetch_assoc($data);

    if ($result) {

        echo "
        <div style='
            width:100%; 
            max-width:800px; 
            margin:30px auto; 
            background:white; 
            border-radius:12px; 
            padding:25px 35px; 
            border:2px solid #1a73e8; 
            box-shadow:0 0 15px rgba(0,0,0,0.15);
            font-family:Arial;
        '>

            <h2 style='
                text-align:center; 
                margin:0; 
                color:#1a73e8; 
                font-size:28px;
                letter-spacing:1px;
            '>Complaint Status Receipt</h2>

            <hr style='border:1px solid #1a73e8; margin:20px 0;'>

            <div style='font-size:18px; line-height:1.7;'>
                <p><strong style='color:#000;'>Complaint Number:</strong> {$result['complaintnumber']}</p>
                <p><strong style='color:#000;'>Full Name:</strong> {$result['fullname']}</p>
                <p><strong style='color:#000;'>Complaint Status:</strong> 
                    <span style='padding:5px 10px; background:#e8f0fe; border-radius:5px; color:#1a73e8;'>
                        {$result['status']}
                    </span>
                </p>
            </div>

            <hr style='border:1px solid #1a73e8; margin:20px 0;'>

            <p style='
                text-align:center; 
                font-size:14px; 
                color:#555;
            '>☺️ Thank you for using our Complaint Management System</p>
        </div>
        ";

    } else {
        echo "<p>No Record Found!</p>";
    }
}
?>

  <?php include('footer1.php'); ?>
</body>
</html>
