<?php
session_start();
$user=$_SESSION['userid'];
include("top.php");
include("../shares/db/mydatabase.inc");
?>
<html>
<head>
    <script>
    
    
    </script>
    <style>
          body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('../temp/img/bgvox2.png') no-repeat center center/cover;
            color: #0f172a;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            gap: 3rem;
            margin-top: 130px;
        }

        .submit-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        .submit-card h2 {
            margin-bottom: 20px;
            color: #1d4ed8;
        }

        label {
            font-weight: 600;
            margin-top: 15px;
            display: block;
        }

        select, textarea, input[type=text], input[type=file] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
        }

        input[type=checkbox] {
            margin-top: 16px;
        }

        .btn-submit {
            margin-top: 20px;
            width: 100%;
            background-color: #1d4ed8;
            color: white;
            border: none;
            padding: 12px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #2563eb;
        }
    
        
        .disclaimer-box {
            max-width: 400px;
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(8px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
        }

        .disclaimer-box h3 {
            color: #b91c1c;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .disclaimer-box p {
            font-size: 0.95rem;
            margin-bottom: 10px;
            color: #334155;
        }

        .msg {
            margin-top: 15px;
            font-weight: 500;
            color: green;
            text-align: center;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #1d4ed8;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
    </head>
    <body>
        <div class="wrapper">
    <div class="submit-card">
        <h2> Submit a Complaint</h2>

        <form action="" method="post" onsubmit="return validateForm();"  enctype="multipart/form-data">
            
            
            
            <label>Type:</label>
            <select name="type" required>
                  <option value="">Select Type</option>
                <?php 
                $sql="select * from tbl_category";
                $tbl=getDatas($sql);
                foreach($tbl as $row){
                    
              ?>
              
                <option value="<?php echo $row[1];?>"><?php echo $row[1];?></option>
                <?php
                      }
                ?>
                
            </select>

            <label>Description:</label>
            <textarea name="content" rows="5" required></textarea>

            <label>Upload Photo (optional):</label>
            <input type="file" name="file">
            
            <label>Date:</label>
            <input type="date" name="date">

            <label>
                <input type="checkbox" name="anonymous" value="1"> Submit as Anonymous
            </label>

            <button class="btn-submit" type="submit"> Submit</button>
        </form>
        </div>
            <div class="disclaimer-box">
         <div style="margin-top: 40px; font-size: 32px; font-weight: 800; letter-spacing: 1px; font-family: 'Inter', serif;">
          VOXERA.
         </div>
         <br>
         <br>
        <h3>⚠️ Disclaimer Before Submitting</h3>
        <p>By submitting a complaint through Voxera, you agree to provide accurate and respectful information.</p>
        <p>False, misleading, or defamatory submissions may result in disciplinary action.</p>
        <p>For Confidential/Sensitive issues such as harassment or misconduct, Submit on Confidential Complaints Section .</p>
        <p>All complaints are reviewed by authorized faculty or admin for appropriate action.</p>
        <p><strong>Voxera</strong> is committed to ensuring a safe, fair, and transparent environment for every student.</p>
    </div>
            
        </div>
    </body>
</html>
<?php

$fldr = "../uploads";
$allowedExts = array("jpg", "gif", "jpeg","mp4","png");
$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
$f=$_FILES["file"]["name"]; // to get name of uploaded file

$size = $_FILES["file"]["size"];
if($_FILES["file"]["size"] > 5000000)
{
die("File Size is ".($size/1000000)."MB, Maximum allowed size is 5MB");
}
if ((($_FILES["file"]["type"] == "image/jpg")
|| ($_FILES["file"]["type"] == "image/jpeg")
|| ($_FILES["file"]["type"] == "image/png")
|| ($_FILES["file"]["type"] == "video/mp4"))

&& ($_FILES["file"]["size"] <= 50000000)
&& in_array($extension, $allowedExts)){
if ($_FILES["file"]["error"] > 0)
{
echo "Return Code: " .$_FILES["file"]["error"]. "<br />";
}
else
{

move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);


$mv_name = $_FILES["file"]["name"];
$mv_type = $_FILES["file"]["type"];
$fname=$fldr."/".$mv_name;
$mv_size = $_FILES["file"]["size"];
    
 if(isset($_POST["type"]))
     
 {
     $ctype=$_POST['type'];
     $ccontent=$_POST['content'];
     $cdate=$_POST['date'];
     $canonymous=$_POST['anonymous'];
    // $fname=$_POST['proof'];
     
    $sql="select student_id from tbl_student where email='$user'";
     $tb=getDatas($sql);
     $sid=$tb[0][0];
     
 
 $sql="INSERT INTO `tbl_comp`(`student_id`, `com_type`, `date`, `status`, `content`, `proof`, `anonymous`) VALUES 
 ('$sid','$ctype','$cdate','Pending','$ccontent','$fname','$canonymous')";
     
     setDatas($sql);
     
  
     msgbox("Data Added...");
    nextPage("view_complaint.php");
 }
}
}
?>