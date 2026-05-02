<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include("top.php");
?>


<head><style>
      body{
        background-image:url(../temp/img/bgvox2.png);
        background-repeat: no-repeat;
      background-size: cover;
    }
    .profile-card {
        background: rgba(255, 255, 255, 0.9);
        max-width: 600px;
        margin: 40px auto;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        padding: 30px;
        margin-top: 130px;
    }

    .profile-card h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #2c3e50;
    }

    .profile-table {
        width: 100%;
        border-collapse: collapse;
        
    }

    .profile-table td {
        padding: 10px 0;
        vertical-align: top;
        font-size: 16px;
    }

    .profile-table label {
        font-weight: bold;
        color: mediumblue;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 15px;
    }

    .profile-table td:nth-child(2) {
        color: #2c3e50;
        text-transform: capitalize;
        
    }

    .edit-button {
        display: block;
        width: 100%;
        background: #1abc9c;
        color: white;
        text-align: center;
        padding: 12px;
        border-radius: 8px;
        margin-top: 30px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        transition: background 0.3s ease;
    }

    .edit-button:hover {
        background: #16a085;
    }

    .page-header {
        text-align: center;
        padding: 50px 20px 20px;
        color: white;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .page-header h4 {
        font-size: 36px;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px #000;
    }

    .page-header .breadcrumb {
        font-size: 16px;
        color: white;
    }
    input[type=text],input[type=date],input[type=number]{
        border:1px black solid;
        border-radius: 8px;
        width:400px;
        height: 40px;
    }
     .aa {
        display: inline-block;
        margin-top: 25px;
        padding: 12px 20px;
        background-color: dodgerblue;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .aa:hover {
        background-color: mediumblue;
        color: white;
    }
</style>

 </head>
<body>
<?php
$sql="select * from tbl_student where email='$user'";
$tbl=getDatas($sql);
/*$name=$tbl[0][1];
$gen=$tbl[0][3];

$add=$tbl[0][4];	
$age=$tbl[0][2];


$email=$tbl[0][6];
$mob=$tbl[0][5];

*/

?>
<div class="profile-card">
    <form action="" method="post">   
        <h2>Edit Profile</h2>
    <table class="profile-table">
        <tr>
                    <td>
                        <label>Name:</label>
                    </td>
                    <td>
                       <input type="text" name="stud_name" value="<?php echo $tbl[0][1];?>">
                      </td>
                </tr>
           <tr><td></td></tr>
                
                  
        <tr>
                    <td>
                        <label> Age:</label>
                    </td>
                    <td>
                       <input type="text" name="age" value="<?php echo $tbl[0][2];?>" >
                      </td>
                </tr>
                <tr><td></td></tr>
                
              <tr>
                    <td>
                        <label> Department:</label>
                    </td>
                    <td>
                       <input type="text" name="department" value="<?php echo $tbl[0][7];?>">
                      </td>
                </tr>
                
                  
                  <tr>
                    <td>
                        <label> Address:</label>
                    </td>
                    <td>
                       <input type="text" name="address" value="<?php echo $tbl[0][6];?>" >
                      </td><tr></tr>
                
           <tr><td></td></tr> 
                <tr>
                    <td>
                        <label> Semester:</label>
                    </td>
                    <td>
                       <input type="text" name="semester" value="<?php echo $tbl[0][8];?>" >
                      </td>
                </tr>
                <tr>
                    <td>
                        <label>Mobile no:</label>
                    </td>
                    <td>
                       <input type="number" name="phone_no" value="<?php echo $tbl[0][4];?>">
                      </td>
                </tr>
           <tr><td></td></tr> 
                
                
               

    </table>

    <center>
             <input type="submit" class="aa" value="UPDATE">
              <a class="aa" href="profile.php">GO TO MY PROFILE</a>
    </center>
  </form>

</div>

<?php
		
		
		if(isset($_POST['stud_name'])){
		
		$a=$_POST['stud_name'];
		
		$b=$_POST['age'];
            
        $f=$_POST['address']; 
        $g=$_POST['department']; 
         $i=$_POST['semester']; 
        $h=$_POST['phone_no'];
       
			

		
		$sql=" UPDATE `tbl_student` SET `stud_name`='$a',`age`='$b',`address`='$f',`department`='$g',`semester`='$i',`phone_no`='$h' where email='$user' ";
		setDatas($sql);
		msgbox("updated");
		nextPage( 'profile.php');
        }
		
		?>


