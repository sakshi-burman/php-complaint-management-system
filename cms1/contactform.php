<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Contact Us Form</title>
<style>
 body {
    font-family: Arial;
    background:#f2f2f2;
    padding:30px;
    margin: 0;
}

h3 {
    font-size: 35px;   
    color: #1a73e8;
    margin-bottom: 15px;
    text-align: center;
}

.form-box {
    background:#fff;
    padding:25px;
    padding-right: 40px;
    width:700px;          
    min-height: 420px;    
    border-radius:8px;
    box-shadow:0 0 12px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
    margin: 40px auto;       
}

input, textarea {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size: 16px;
}

button {
    background:#2196f3;
    border:0;
    padding:12px 18px;
    color:white;
    border-radius:15px;
    cursor:pointer;
    font-size:16px;
    margin: 0 auto;   
    display: block;   
}

.success {
    font-size: 24px;
    font-weight: bold;
    color: #0a8a25;
    text-align: center;
    margin-top: 20px;
}

</style>
</head>
<body>

<div class="form-box">
  <h3>Contact Us Form</h3>
  <form action="contactform.php" method="POST">
      <label>Name</label>
      <input type="text" name="a1" placeholder="Name" required>

      <label>Subject</label>
      <input type="text" name="a2" placeholder="Subject" required>

      <label>Phone Number</label>
      <input type="tel" name="a3" placeholder="Phone Number" required>

      <label>Address</label>
      <textarea name="a4" placeholder="Address" required></textarea>

      <button type="submit" name="a5">Save</button>
  </form>
<?php

if(isset($_POST["a5"]))
{
    $link = mysqli_connect("localhost","root","");
    mysqli_select_db($link,"db1");

    $a = $_POST["a1"];
    $b = $_POST["a2"];
    $c = $_POST["a3"];
    $d = $_POST["a4"];
    $query = "INSERT INTO record2(name,subject,phonenumber,address) 
              VALUES ('$a','$b','$c','$d')";

    mysqli_query($link, $query);

  echo "<div class='success'>
  ✔ Thank you!. We'll contact you soon.
</div>";
}
?>
</div>
</body>
</html>
