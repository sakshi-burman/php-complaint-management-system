<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html>
<head>
     <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | All Complaints</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0px;
    }
    h2 {
        text-align: center;
        color: #0c152b;
        margin-bottom: 20px;
        font-size: 28px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    th {
        background: #0c152b;
        color: white;
        padding: 12px;
        font-size: 16px;
        text-align: left;
    }
    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }
    tr:hover {
        background: #f1f4f8;
    }
    button {
	border-radius:5px;
	background-color:#0c152b;
	margin: 0 0 10px 455px;
	color: white;
	cursor: pointer;
  }
  /* Dashboard Layout */
.sidebar {
    width: 250px;
    height: 100vh;
    background: #136ce1e6;
    color: white;
    position: fixed;
    padding-top: 20px;
}

.sidebar h2 {
    text-align: center;
}

.sidebar a {
    display: block;
    padding: 12px;
    text-decoration: none;
    color: white;
    margin-top: 10px;
}

.sidebar a:hover {
    background: #020332;
}

.content {
    margin-left: 250px;
    padding: 20px;
    color: #04055d;
}

</style>

</head>
<body>
<div class="sidebar">
    <h2 style="color: white;">Admin Panel</h2><hr>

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
<h2>All Complaints</h2>

<table border="1">
<tr>
    <th>Complaint Number</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Type</th>
    <th>Description</th>
</tr>

<?php
$link = mysqli_connect("localhost","root","");
mysqli_select_db($link,"db1");

$query = "SELECT * FROM record4";
$data  = mysqli_query($link,$query);

if(mysqli_num_rows($data) > 0){

    while($result = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?php echo $result['complaintnumber']; ?></td>
    <td><?php echo $result['fullname']; ?></td>
    <td><?php echo $result['phonenumber']; ?></td>
    <td><?php echo $result['email']; ?></td>
    <td><?php echo $result['complainttype']; ?></td>
    <td><?php echo $result['describecomplaint']; ?></td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='6'>No Record Found</td></tr>";
}
?>

</table>
</div>
</body>
</html>
