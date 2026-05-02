 <?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>


<html>
<head>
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
            margin-top: 0px;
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
            width: 400px;;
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
      
        
         <center>
             <div class="wrapper">
    <div class="submit-card">
        <h3>SUGGESTION BOX</h3>
        <table>
        <form action="" method="post">

                <tr>
                    <td>
                        <label>Name:</label></td>
                       <td><input type="text" name="faculty_name" value=""><br>
                    </td></tr>
                <tr>
                    <td>
                        <label>suggestion:</label> </td>   
                    <td><textarea name="suggestion"></textarea>
                    </td></tr>
        <tr>
            <td>
                <input type="submit" value="submit"> </td>
            <td><input type="reset" value="reset"></td>
                </tr>
        </form>
        </table>
             </div>
             </div>
        </center>
    </body>
    </html>
<?php
if(isset($_POST['faculty_name']))
{
$a=$_POST['faculty_name'];
$b=$_POST['suggestion'];
//
//$sql="select * from tbl_suggestion where cat_name='$b'";
//$tbl=getDatas($sql);
$sql="select * from tbl_faculty where email='$user'";
$tbl=getDatas($sql);
    $fid=$tbl[0][0];
    
$sql="INSERT INTO `tbl_suggestion`(`staff_id`, `fac_name`, `suggestion`) VALUES('$fid','$a','$b')";
setDatas($sql);
		
    msgbox('Success');
    nextpage("view_suggestion.php");
        
}
?>
