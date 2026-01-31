<?php
// Start the session
session_start();

// Database Connection
$link = mysqli_connect("localhost","root","");
mysqli_select_db($link,"db1");

// ------------ DELETE RECORD USING PHONE NUMBER ------------
if(isset($_GET['delete'])){
    $phone = $_GET['delete'];
    mysqli_query($link, "DELETE FROM record2 WHERE phonenumber='$phone'");
    header("Location: contactcrud.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
     <link rel="icon" type="image/png" sizes="32x32" href="1.png">
  <title>Manage Contact</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0;
    }
    h2 {
        text-align: center;
        color: #0c152b;
        margin-bottom: 20px;
        font-size: 26px;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        height: 100vh;
        background: #136ce1e6;
        color: white;
        position: fixed;
        padding-top: 20px;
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
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    th {
        background: #0c152b;
        color: white;
        padding: 12px;
    }
    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }
    tr:hover {
        background: #f1f4f8;
    }

    /* Delete Button Only */
    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 7px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
    }
    .btn-delete:hover {
        opacity: 0.85;
    }
</style>

</head>
<body>

<!-- SIDEBAR -->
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

<!-- CONTENT -->
<div class="content">

<h2>All Contact Messages</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Subject</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php
$data = mysqli_query($link, "SELECT * FROM record2");

if(mysqli_num_rows($data) > 0){
    while($row = mysqli_fetch_assoc($data)){
        echo "
        <tr>
            <td>{$row['name']}</td>
            <td>{$row['subject']}</td>
            <td>{$row['phonenumber']}</td>
            <td>{$row['address']}</td>
            <td>
                <a class='btn-delete' href='contactcrud.php?delete={$row['phonenumber']}' 
                   onclick='return confirm(\"Delete this record?\")'>Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No Record Found</td></tr>";
}
?>

</table>

</div>
</body>
</html>
