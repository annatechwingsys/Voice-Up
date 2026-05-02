<?php  
session_start();
$user=$_SESSION['userid'];
include("top.php");
include_once("../shares/db/mydatabase.inc");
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

      td:nth-of-type(1)::before { content: "Name"; }
            td:nth-of-type(2)::before { content: "Address"; }
            td:nth-of-type(3)::before { content: "Department"; }
            td:nth-of-type(3)::before { content: "Semester"; }
            td:nth-of-type(4)::before { content: "Phno"; }
            td:nth-of-type(5)::before { content: "Email"; }
        }
            .bt{
                height: 30px;
                width: 120px;
                border: none;
                background-color:#00b4d8;
                color: white;
                border-radius: 8px;
            }
             .bt2{
                height: 30px;
                width: 120px;
                border: none;
                background-color:#e9204f;
                color: white;
                border-radius: 8px;
            }
    </style>
    
    
    </head>

<body>
    
    <?php
      
    $sql="select student_id from tbl_student where email='$user'";
     $tb=getDatas($sql);
     $sid=$tb[0][0];
     
$sql="select * from tbl_comp where student_id='$sid'";
$tbl=getDatas($sql);
if($tbl==null)
{
         echo  " <h1 style='position:relative;color:red;left:400px;top:300px;'>NO DATA UPDATED !!!! </h1>";

}
else
{
  ?>
     <h1>STUDENTS</h1>
    <table border="1">
  <tr> 
      <th>NO.</th>
  <th>CATEGORY</th>
  <th>INCIDENT DATE</th>
      <th>CONTENT</th>
      <th>PROOF</th>
      <th>STATUS</th>
      <th colspan="2">ACTION</th>
      

</tr>
  <?php
    $p=1;
    for($i=0;$i<count($tbl);$i++)
  {
for($j=0;$j<count($tbl[$i]);$j++)
{
}
  ?>

<tr>
    <td><?php echo $p;?></td>
<td><?php echo $tbl[$i][2];?></td>
<td><?php echo $tbl[$i][3];?></td> 
    <td><?php echo $tbl[$i][5];?></td>
    <td><img src="<?php echo $tbl[$i][6];?>" width="100" height="100"></td>
    <td><?php echo $tbl[$i][4];?></td>
    <td>
        <a href="edit_complaint.php?cid=<?php echo $tbl[$i][0];?>"><button class="bt" >EDIT</button></a>
        <a href="?$cid=<?php echo $tbl[$i][0];?>"><button class="bt2">DELETE</button></a>
    </td>
   
</tr>
<?php
}
}
?>
    </table>
  
    
    
    </body>


</html>