<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint Management - Modern UI</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="crud.css">
<script>
function setRequired(buttonType) {
    let saveFields = ["t1","t2","t3","t4","t5","t6"];
    let allFields = document.querySelectorAll("input[type='text']");

    allFields.forEach(f => f.required = false);

    if(buttonType === "save"){
        saveFields.forEach(id => {
            document.getElementsByName(id)[0].required = true;
        });
    } else {
        document.getElementsByName("t7")[0].required = true;
    }
}
</script>
</head>
<body>

<!-- SUCCESS POPUP -->
<div id="successBox" class="success-popup">
    <i class="fa-solid fa-circle-check"></i>
    Complaint Submitted Successfully!
</div>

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
<div class="container">
    <h2><i class="fa-solid fa-file-alt"></i> Complaint Form</h2>

    <form method="post">

        <div class="input-box">
            <i class="fa-solid fa-hashtag"></i>
            <input type="text" name="t1" placeholder="Complaint Number" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="t2" placeholder="Full Name" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="t3" placeholder="Phone Number" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-envelope"></i>
            <input type="text" name="t4" placeholder="Email" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-list"></i>
         <select type="text" name="t5" required>
            <option value="">Select Complaint Type</option>
            <option>Service Issue</option>
            <option>Delay</option>
            <option>Payment Issues</option>
            <option>Other</option>
         </select>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-comment"></i>
            <input type="text" name="t6" placeholder="Describe Complaint" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" name="t7" placeholder="Enter Complaint Number For Edit/Delete/Show" required>
        </div>

        <div class="btn-group">
            <button type="submit" name="b1" onclick="setRequired('save')"><i class="fa-solid fa-save"></i> Save</button>
            <button type="submit" name="b2" class="btn-red" onclick="setRequired('other')"><i class="fa-solid fa-trash"></i> Delete</button>
        </div>

        <div class="btn-group">
            <button type="submit" name="b3" class="btn-blue" onclick="setRequired('other')"><i class="fa-solid fa-pen"></i> Update</button>
            <button type="submit" name="b4" class="btn-yellow" onclick="setRequired('other')"><i class="fa-solid fa-eye"></i> Show</button>
        </div>

    </form>
<div id="showResult" 
     style="margin-top:20px; padding:15px; background:#eaf4ff; color:#064e8e; 
            border-left:5px solid #3b82f6; border-radius:8px; display:none;">
</div>

<?php
if(isset($_POST["b1"]))
{
$link=mysqli_connect("localhost","root","");
mysqli_select_db($link,"db1");
$a = $_POST["t1"];
$b = $_POST["t2"];
$c = $_POST["t3"];
$d = $_POST["t4"];
$e = $_POST["t5"];
$f = $_POST["t6"];
$query="INSERT INTO record4(complaintnumber,fullname,phonenumber,email,complainttype,describecomplaint) VALUES('$a','$b','$c','$d','$e','$f')";
mysqli_query($link, $query);
echo "<script>
document.getElementById('successBox').innerHTML =
'<i class=\"fa-solid fa-circle-check\"></i> Complaint Submitted Successfully!';
showSuccess();
</script>";
}

if(isset($_POST["b2"]))
{
$link=mysqli_connect("localhost","root","");
mysqli_select_db($link,"db1");
$complaintnumber=$_POST["t7"];
$delquery="DELETE FROM record4 WHERE complaintnumber='$complaintnumber'";
mysqli_query($link,$delquery);
echo "<script>
document.getElementById('successBox').innerHTML =
'<i class=\"fa-solid fa-circle-check\"></i> Complaint Deleted Successfully!';
showSuccess();
</script>";

}
?>
<?php
if(isset($_POST["b3"]))
{
$link=mysqli_connect("localhost","root","");
mysqli_select_db($link,"db1");
$a=$_POST["t1"];
$b=$_POST["t2"];
$c=$_POST["t3"];
$d=$_POST["t4"];
$e=$_POST["t5"];
$f=$_POST["t6"];
$r=$_POST["t7"];
$g="UPDATE record4 SET complaintnumber='$a',fullname='$b',phonenumber='$c',email='$d',complainttype='$e',describecomplaint='$f'  where complaintnumber='$r'";
mysqli_query($link,$g);
echo "<script>
document.getElementById('successBox').innerHTML =
'<i class=\"fa-solid fa-circle-check\"></i> Complaint Updated Successfully!';
showSuccess();
</script>";

}
?>
<?php
if(isset($_POST["b4"]))
{
    $link=mysqli_connect("localhost","root","");
    mysqli_select_db($link,"db1");
    $seldata=$_POST["t7"];
    $query="SELECT * FROM record4 WHERE complaintnumber='$seldata'";
    $data=mysqli_query($link,$query);

    if(mysqli_num_rows($data) > 0){
        $result=mysqli_fetch_assoc($data);

        echo "<script>
                document.getElementById('showResult').style.display='block';
                document.getElementById('showResult').innerHTML =
                ` <b>Complaint No:</b> {$result['complaintnumber']} <br>
                  <b>Name:</b> {$result['fullname']} <br>
                  <b>Phone:</b> {$result['phonenumber']} <br>
                  <b>Email:</b> {$result['email']} <br>
                  <b>Type:</b> {$result['complainttype']} <br>
                  <b>Description:</b> {$result['describecomplaint']} `;
              </script>";
    }
    else {
        echo "<script>
                document.getElementById('showResult').style.display='block';
                document.getElementById('showResult').innerHTML =
                '<b style=color:red>No Complaint Found!</b>';
              </script>";
    }
}
?>
</div>
<script>
    function showSuccess() {
        let box = document.getElementById("successBox");
        box.style.display = "block";
        setTimeout(() => {
            box.style.display = "none";
        }, 3000);
    }
 </script>
 </div>
</body>
</html>

