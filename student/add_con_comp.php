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
            color: red;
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
        <h2> Submit a Confidential Complaint</h2>

        <form method="post" enctype="multipart/form-data">
            <label>Type:</label>
            <select name="com_type" required>
                <option value="">Select Type</option>
                 <option value="harassment">Harassment</option>
                <option value="ragging">Ragging</option>
                <option value="other">Other</option>
            </select>
            
            <label>Accust</label>
             <input type="text" name="accust" required>
            
            <label>Date:</label>
            <input type="date" name="date">

            <label>Description:</label>
            <textarea name="content" rows="5" required></textarea>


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
        <p>By submitting a Sensitive Complaint through Voxera, you acknowledge that this section is dedicated to reporting issues of harassment, misconduct, discrimination, or similar serious matters.</p>

<p>Please provide clear and factual details to help the faculty or admin conduct an appropriate investigation.</p>

<p>Include information about the accused person (name, department, or role) in the description, if known.</p>

<p>All sensitive complaints are handled confidentially and securely.

False, misleading, or defamatory submissions may result in disciplinary action.
Voxera is committed to maintaining a safe, respectful, and transparent environment for every student.</p>
    </div>
        </div>
    </body>
</html>
<?php

 if(isset($_POST['com_type']))
     
 {
     $ctype=$_POST['com_type'];
     $ccontent=$_POST['content'];
     $cdate=$_POST['date'];
     $caccust=$_POST['accust'];
     
    // $fname=$_POST['proof'];
     
    $sql="select student_id from tbl_student where email='$user'";
     $tb=getDatas($sql);
     $sid=$tb[0][0];
     
 
 $sql="INSERT INTO `tbl_confidential`( `student_id`, `com_type`, `date`, `content`, `accust`, `status`) VALUES('$sid','$ctype','$cdate','$ccontent','$caccust','Pending')";
     
     setDatas($sql);
     
  
     msgbox("Data Added...");
    nextPage("view_con_comp.php");
 }
?>
