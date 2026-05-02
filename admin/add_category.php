<?php
include("top.php");
//include("../shares/db/mydatabase.inc");
?>
<html>
<head>
    
    
    </head>
<body>
     <form action="" method="post" onsubmit="return validateForm();"  enctype="multipart/form-data">
    
         
         <label>complaint id</label>
         <input type="id" name="id">
         
         <label>complaint name</label>
         <input type="name" name="name">
    </form>
    </body>
</html>
<?php


if(isset($_POST["stud_name"]))
     
 {
     $sname=$_POST['id'];
     $sage=$_POST['name'];
    
 
 $sql="INSERT INTO tbl_student(stud_name,age,email,phone_no,gender,address,department,semester,std_img) VALUES ('$sname','$sage','$semail','$sphone','$sgender','$sadd','$sdepartment','$ssemester','$fname')";
     
     setDatas($sql);
    
     
     setDatas($sql);
     msgbox("Successfully Registered!");
 }

?>