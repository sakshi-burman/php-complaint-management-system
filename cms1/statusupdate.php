<!DOCTYPE html>
<html>
<head>
    <title>Admin Status Update</title>
    <link rel="stylesheet" href="status.css">

    <script>
function setRequired(buttonType) {
    let saveFields = ["a1", "a2", "a3"];
    let allFields = document.querySelectorAll("input[type='text']");

    allFields.forEach(f => f.required = false);

    if (buttonType === "save") {
        saveFields.forEach(id => {
            document.getElementsByName(id)[0].required = true;
        });
    } else {
        document.getElementsByName("a4")[0].required = true;
    }
}
    </script>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2><hr>
    <a href="adminpanel1.php">Home</a>
    <a href="allcomplaints.php">All Complaints</a>
    <a href="crud.php">Complaint Form</a>
    <a href="statusupdate.php">Complaint Status</a>
    <a href="allstatus.php">Show All Status</a>
    <a href="showcontact.php">Contact Us</a>
    <a href="contactcrud.php">Manage Contact</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
<div class="box">
<h1>Complaint Status</h1>

<form method="post">

    <label>Complaint Number</label>
    <input type="text" name="a1" required><br>

    <label>Full Name</label>
    <input type="text" name="a2" required><br>

    <label>Select Status</label>
    <select name="a3" required>
        <option value="Pending">Pending</option>
        <option value="In-Process">In-Process</option>
        <option value="Completed">Completed</option>
    </select><br>

    <label>Enter Complaint Number</label>
    <input type="text" name="a4"><br>

    <div class="btn-row">
        <button type="submit" name="b1" onclick="setRequired('save')" class="save-btn">Save</button>
        <button type="submit" name="b2" onclick="setRequired('other')" class="delete-btn">Delete</button>
    </div>

    <div class="btn-row">
        <button type="submit" name="b3" onclick="setRequired('other')" class="update-btn">Update</button>
        <button type="submit" name="b4" onclick="setRequired('other')" class="show-btn">Show</button>
    </div>

</form>
</div>

<?php
// SAVE
if (isset($_POST["b1"])) {
    $link = mysqli_connect("localhost", "root", "");
    mysqli_select_db($link, "db1");

    $a = $_POST["a1"];
    $b = $_POST["a2"];
    $c = $_POST["a3"];

    $query = "INSERT INTO record3(complaintnumber, fullname, status) VALUES('$a', '$b', '$c')";
    mysqli_query($link, $query);

    echo "<p>Status Saved Successfully!</p>";
}

// DELETE
if (isset($_POST["b2"])) {
    $link = mysqli_connect("localhost", "root", "");
    mysqli_select_db($link, "db1");

    $complaintnumber = $_POST["a4"];

    $delquery = "DELETE FROM record3 WHERE complaintnumber='$complaintnumber'";
    mysqli_query($link, $delquery);

    echo "<p>Status Deleted Successfully!</p>";
}

// UPDATE
if (isset($_POST["b3"])) {
    $link = mysqli_connect("localhost", "root", "");
    mysqli_select_db($link, "db1");

    $a = $_POST["a1"];
    $b = $_POST["a2"];
    $c = $_POST["a3"];
    $d = $_POST["a4"];

    $e = "UPDATE record3 SET complaintnumber='$a', fullname='$b', status='$c' WHERE complaintnumber='$d'";
    mysqli_query($link, $e);

    echo "<p>Status Updated Successfully!</p>";
}

// SHOW RECEIPT
if (isset($_POST["b4"])) {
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
            '>Complaint Status Receipt</h2>

            <hr style='border:1px solid #1a73e8;'>

            <div style='font-size:18px; line-height:1.7;'>
                <p><strong>Complaint Number:</strong> {$result['complaintnumber']}</p>
                <p><strong>Full Name:</strong> {$result['fullname']}</p>
                <p><strong>Complaint Status:</strong>
                    <span style='padding:5px 10px; background:#e8f0fe; border-radius:5px; color:#1a73e8;'>
                        {$result['status']}
                    </span>
                </p>
            </div>

            <hr style='border:1px solid #1a73e8;'>

            <p style='text-align:center; color:#555;'>Thank you for using Complaint Management System</p>
        </div>
        ";

    } else {
        echo "<p>No Record Found!</p>";
    }
}
?>
</div>
</body>
</html>
