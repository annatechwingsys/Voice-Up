<?php  
session_start();
$user=$_SESSION['userid'];
include("top.php");
//include_once("../shares/db/mydatabase.inc");
?>
<html>
<head> 
        <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 30px;
            background-color: #f5f7fa;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 16px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background-color: #009879;
            color: #ffffff;
        }

        th, td {
            padding: 14px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f3f3f3;
        }

        tbody tr:hover {
            background-color: #e0f7fa;
            transition: background-color 0.3s ease;
        }

        th {
            font-weight: bold;
            text-transform: uppercase;
        }

        @media screen and (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 5px;
                padding: 10px;
                background-color: white;
            }

            td {
                position: relative;
                padding-left: 50%;
                text-align: left;
            }

            td::before {
                position: absolute;
                top: 14px;
                left: 15px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #333;
            }

         7   td:nth-of-type(1)::before { content: "Name"; }
            td:nth-of-type(2)::before { content: "Address"; }
            td:nth-of-type(3)::before { content: "Department"; }
            td:nth-of-type(3)::before { content: "Semester"; }
            td:nth-of-type(4)::before { content: "Phno"; }
            td:nth-of-type(5)::before { content: "Email"; }
        }
    </style>
    
    
    </head>

<body>
    
    <?php
    $sql="select department,semester from tbl_faculty where email='$user'" ;
    $tb=getDatas($sql);
    $department=$tb[0][0];
    $semester=$tb[0][1];
    $sql="select tbl_student.*,tbl_login.* from tbl_student join tbl_login on tbl_student.email=tbl_login.username where tbl_login.status='0' and tbl_student.department='$department' and tbl_student.semester='$semester' ";
$tbl=getDatas($sql);
if($tbl==null)
{
  echo"no datas";
}
else
{
  ?>
     <h1>STUDENTS</h1>
    <table border="1">
  <tr>     
  <th>Name</th>
  <th>Address</th>
      <th>Department</th>
      <th>Semester</th>
      <th>Phno</th>
      <th>Email</th>
      <th>Image</th>
      <th colspan="2">ACTIVATE</th>
      

</tr>
  <?php
    for($i=0;$i<count($tbl);$i++)
  {
for($j=0;$j<count($tbl[$i]);$j++)
{
}
  ?>

<tr>
<td><?php echo $tbl[$i][1];?></td>
<td><?php echo $tbl[$i][6];?></td> 
    <td><?php echo $tbl[$i][7];?></td>
    <td><?php echo $tbl[$i][8];?></td>
    <td><?php echo $tbl[$i][4];?></td>
    <td><?php echo $tbl[$i][3];?></td>
    <td>
    <img src="<?php echo $tbl[$i][9];?>" width="100" height="100">
    </td>
    <td>
      <button>  <a href="?email=<?php echo $tbl[$i][3];?>&mod=act"><font color="green">ACTIVE</font> </a></button>
        </td>
        	    <td>
       <button><a href="?email=<?php echo $tbl[$i][3];?>&mod=inact"><font color="red">INACTIVE</font> </a></button>
        </td>
</tr>
<?php
}
}
?>
  
    
    
    </body>
<?php
if(isset($_GET['email'])){
$fid=$_GET['email'];// to get the value from the hyper link    
$mod=$_GET['mod'];// to get the value from the hyper link 
    if($mod=='act'){
 $sql="update tbl_login set status='1' where username='$fid'";
    setDatas($sql);
        msgbox("Status Changed");
    nextPage("approved_std.php");
    
}
else{
    $sql="update tbl_login set status='0' where username='$fid'";
    setDatas($sql);
    msgbox("Status Changed");
    nextPage("new_student.php");
     
}
}
?>


</html>