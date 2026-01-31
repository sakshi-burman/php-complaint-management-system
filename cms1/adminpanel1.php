<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: loginform.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="2.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2><hr>
    <a href="adminpanel1.php">Home</a>
    <a href="allcomplaints.php">All Complaints</a>
    <a href="crud.php">Complaint Form</a>
    <a href="statusupdate.php">Complaint Status</option>
    <a href="allstatus.php">Show All Status</option>
    <a href="showcontact.php">Contact Us</a>
    <a href="contactcrud.php">Manage Contact</a>
    <a href="logout.php">Logout</a>
</div>
<div class="content">
 <div class="sticker"></div>
    <h1 class="a1">Hello🖐, <?php echo $_SESSION['admin']; ?>!</h1><br>
     <h1 class="a2"><?php echo $_SESSION['username']; ?>,Welcome to the Admin Dashboard</h1><br>
    <h2 class="a3">Manage users, complaints, and track system performance.</h2>
   </div>

</body>
</html>