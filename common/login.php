<?php
session_start();
include("top.php");
include("../shares/db/mydatabase.inc");
?>
<html>
<head>
    <title>LOGIN</title>
    
      <meta charset="utf-8">
        <title>voxera.</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">
    

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:slnt,wght@-10..0,100..900&display=swap" rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link rel="stylesheet" href="../temp/lib/animate/animate.min.css"/>
        <link href=" ../temp/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="../temp/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="../temp/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="../temp/css/style.css" rel="stylesheet">
<style>
   body {
    font-family: Arial, sans-serif;
    background: url("../temp/img/bgvox2.png") no-repeat center center/cover;
    display: flex;
    justify-content: center; /* horizontal center */
    align-items: center;     /* vertical center */
    min-height: 100vh;       /* full viewport height */
    margin: 0;
}

   .form-wrapper {
    margin-top: 50px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    width: 350px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  }
      table {
    width: 100%;
  }
    h2 {
    text-align: center;
    color: #333;
    margin-bottom: 10px;
  }
      p {
    font-size: 14px;
    text-align: center;
    color: #555;
    margin-bottom: 20px;
  }
      label {
    font-weight: bold;
    color: #333;
    font-size: 14px;
  }
    input[type="text"],input[type="password"] {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.6);
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
  }
    input[type="submit"] {
    width: 100%;
    padding: 10px;
    background: #0056b3;
    color: white;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-weight: bold;
  }

  input[type="submit"]:hover {
    background: black;
  }
</style>
</head>

    <body background="../temp/img/bgvox2.png">
    <center>
        <div class="form-wrapper">
    <form action="" method="post">
    <table>
        <tr>
            <td colspan="2"><h2>Welcome!</h2></td>
          </tr>
        <tr>
            <td colspan="2"><p>Please enter your Username & Password below to Log in.</p></td>
          </tr>
          <tr>
        <tr>
            <td>
            <label>USERNAME</label>
            </td>
            <td>
            <input type="text" name="username" required>
           </td>
       </tr>
        
        <tr>
            <td>
            <label>PASSWORD</label>
            </td>
            <td>
            <input type="password" name="password" required>
           </td>
       </tr>
        
        <tr>
                <td colspan="2">
                <input type="submit" value="LOGIN">
                </td>
        </tr>
        <tr>
  <td colspan="2" style="text-align:center; padding-top: 10px;">
    <span style="font-size: 13px; color:black;">Don't have an account?<br>
      <a href="stud_reg.php">Student Sign Up</a> |
      <a href="fac_reg.php">Faculty Sign Up</a>
    </span>
  </td>
</tr>
        </table>
    </form>
        </div>
        </center>
    </body>
</html>
<?php
		if(isset($_POST['username']))
		{
		   $a=$_POST['username'];
		   $b=$_POST['password'];
		   
		   $sql="select user_type,status from tbl_login where username='$a' and password='$b'";
		   $tbl=getDatas($sql);
		   $msg=mysql_error();
		   if($tbl<0)
		   {
			   $msg="inavlid login";
			   echo "<font color='white'>".$msg."</font>";	
		   }
		   if($msg=="")
		   {
			   if(count($tbl)>0)
			   {
				   if($tbl[0][0]==faculty)
				   {
					   if($tbl[0][1]==1)
				   {
				  nextPage( '../'.$tbl[0][0].'/fac_home.php');
                   $_SESSION['userid']=$a;

			   }
			   else
			   {
				   $msg="Sorry!!! You are not eligible for login!!";
				   echo"<script>alert('Sorry!!! You are not eligible for login!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				   }
				   
				  else if($tbl[0][0]==student)
				   {
					   if($tbl[0][1]==1)
				   {
				  nextPage( '../'.$tbl[0][0].'/std_home.php');
                   $_SESSION['userid']=$a;

			   }
			   else
			   {
				   $msg="Sorry!!! You are not eligible for login!!";
				   echo"<script>alert('Sorry!!! You are not eligible for login!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				   }
                   

				   else{
				  nextPage( '../'.$tbl[0][0].'/top.php');
                     $_SESSION['userid']=$a;
                  
			   }
			   
			   }
			   else{
				   
				   $msg="invalid";
				   echo"<script>alert('Invalid login !!!');</script>";
				echo "<script> parent.location.href='../common/login.php';</script>";
			   }
				
		   
		}
		}
		
		?>