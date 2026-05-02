<?php
include("top.php");
include("../shares/db/mydatabase.inc");
?>

<html>
<head>
 <style>
     body {
    font-family: Arial, sans-serif;
    background-size: cover;
    background-position: center;
     }
    
     .form-wrapper {
  width: 800px;
  height: 560px;
  background-color: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  border-radius: 40px;
  align-content: center;
  margin-top: 130px;
    }
 


      table{
        width: 500px;
        height: 500px;
    }
    
     input[type=number]{
        width: 200px;
        height:25px;
         border-radius: 8px;
     }
    input[type=text],input[type=password],input[type=email],select{
        border: none;
        width: 200px;
        height:45px;
        background color: black;
        border-radius: 8px;
    }
    
     textarea{
         width: 504px;
         height: 90px;
         border-radius: 8px;
         
     }
    label{
        color: black;
        /*font-weight: bold;*/
    }
     input[type="submit"]:hover,input[type="reset"]:hover {
     background-color: black;
       }
     
     input[type="submit"],input[type="reset"] {
    width: 104px;
    padding: 10px;
    background: #0056b3;
    color: white;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-weight: bold;
     }

</style>
<script>
             function validatePhoneNumber(input) {
            const value = input.value.trim();
            const errorElement = document.getElementById('err_contact');
    
            input.value = value.replace(/\D/g, '');

            if (input.value.length > 10) {
                input.value = input.value.slice(0, 10);
            }

            if (input.value.length !== 10) {
                errorElement.innerText = "Phone number must be exactly 10 digits";
            } else {
                errorElement.innerText = "";
            }
        }

        function validatePassword(input) {
            const password = input.value;
            const errElement = document.getElementById('err_pwd');

            if (password.length < 8) {
                errElement.innerText = "Password must be at least 8 characters.";
                return;
            }

            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasDigit = /\d/.test(password);
            const hasSpecial = /[\W_]/.test(password);

            if ((hasUpper + hasLower + hasDigit + hasSpecial) < 3) {
                errElement.innerText = "Password must contain 3 of: uppercase, lowercase, number, special char.";
                return;
            }

            errElement.innerText = "";
        }

        function confirmPasswordMatch() {
            const pwd = document.getElementById("std_password").value;
            const cpwd = document.getElementById("std_cpassword").value;
            const errElement = document.getElementById('err_cpwd');

            if (pwd !== cpwd) {
                errElement.innerText = "Passwords do not match.";
            } else {
                errElement.innerText = "";
            }
        }

        function validateEmail(input) {
            const email = input.value.trim();
            const errElement = document.getElementById("err_email");
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!pattern.test(email)) {
                errElement.innerText = "Enter a valid email address.";
            } else if (!email.endsWith(".com")) {
                errElement.innerText = "Email must end with '.com'";
            } else {
                errElement.innerText = "";
            }
        }
        var verifyText = function(e, err) {
            document.getElementById(err).innerHTML = "";
            var code;
            if (!e)
                var e = window.event;
            if (e.keyCode)
                code = e.keyCode;
            else if (e.which)
                code = e.which;
            var character = String.fromCharCode(code);
            var AllowRegex = /^[\ba-zA-Z\s-]$/;
            if (AllowRegex.test(character))
                return true;
            //alert("Only Text Values");
            document.getElementById(err).innerHTML = "Only Text Values";
            return false;
        };
function validatePincode(input) {
    const value = input.value.trim().replace(/\D/g, '');
    input.value = value.slice(0, 6);
    const err = document.getElementById("err_pincode");

    if (value.length !== 6) {
        err.innerText = "Pincode must be exactly 6 digits.";
    } else {
        err.innerText = "";
    }
}

function validateEmpId(input) {
    const value = input.value.trim().replace(/\D/g, '');
    input.value = value.slice(0, 11);
    const err = document.getElementById("err_empid");

    if (value.length !== 11) {
        err.innerText = "ID must be exactly 11 digits.";
    } else {
        err.innerText = "";
    }
}

       function validateForm() {
    const fields = ['err_contact', 'err_pwd', 'err_cpwd', 'err_email', 'err_name', 'err_pincode', 'err_empid'];
    for (let i = 0; i < fields.length; i++) {
        if (document.getElementById(fields[i]).innerText !== '') {
            alert("Please fix the errors before submitting.");
            return false;
        }
    }
    return true;
}
</script>
</head>
<body  background="../temp/img/bgvox2.png">

<center>
    <div class="form-wrapper">
<h1> FACULTY REGISTRATION</h1>
    <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm();">
        <table>
            
        <tr>
            <td>
            <label>NAME</label>
            </td>
            <td>
            <input type="text" name="fac_name" required onkeypress="return verifyText(event,'err_name');">
            <br><span id="err_name" class="err"></span>
            </td>
             <td>
              <label>IMAGE</label>
                </td>
                <td>
                    <input type="file" name="file">
                </td>
            </tr>
            
         <tr>
            <td>
            <label>AGE</label>
            </td>
            <td>
            <input type="number" name="fac_age" min="1" max="99" required>
                   </td>
             <td>
            <label>GENDER</label>
            </td>
            <td>
            <input type="radio" name="fac_gender" checked value="Male">MALE
                <input type="radio" name="fac_gender" checked value="Female">FEMALE
                   </td>
            </tr>
           
             <tr>
            <td>
            <label>EMAIL</label>
            </td>
            <td>
            <input type="email" name="fac_email" oninput="validateEmail(this);" required>
                <div id="err_email" class="err"></div>
                   </td>
             <td>
            <label>PHONE</label>
            </td>
            <td>
            <input type="text" name="fac_phone" oninput="validatePhoneNumber(this);" required>
                <div id="err_contact" class="err"></div>
                   </td>
            </tr>
             
        <tr>
            <td>
            <label>ADDRESS</label>
            </td>
            <td colspan="6">
            <textarea name="fac_add"  required></textarea>
            </td>
       </tr>
        <tr>
            <td>
            <label>DEPARTMENT</label>
            </td>
            <td>
                
            <select name="department">
                <option value=" "> </option>
                <option value="computer application">COMPUTER APPLICATION</option>
                 <option value="commerce"> COMMERCE</option>
                 <option value="arts"> ARTS</option>
                 <option value="management">MANAGEMENT</option>
                 <option value="humanities">HUMANITIES</option>
                </select>

                 </td>
            <td>
            <label>SEMESTER</label>
            </td>
          <td>
                
            <select name="semester">
                <option value=" "> </option>
                <option value="s1">S1</option>
                 <option value="s2">S2</option>
                 <option value="s3">S3</option>
                 <option value="s4">S4</option>
                 <option value="s5">S5</option>
                <option value="s6">S6</option>
                </select>

           </td>
        </tr>
            

            
           <tr>
            <td>
                <label> PASSWORD</label>
                </td>
            <td>
                <input type ="password" name= "pass" oninput="validatePassword(this);" required>
                <div id="err_pwd" class="err"></div>
            </td>
                <td><label>CONFIRM PASSWORD:</label></td>
                        <td>
                            <input type="password"  oninput="confirmPasswordMatch();" required>
                            <div id="err_cpwd" class="err"></div>
                        </td>
            </tr>
            
            
          
            <tr>
                <td>
                <input type="reset" value="CLEAR ALL">
                </td>
                <td>
                <input type="submit" value="SIGN-UP">  
                </td>
            </tr>
        
            
            
        </table>
        
        
        </form>
</div>    
</center>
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
    
 if(isset($_POST["fac_name"]))
     
 {
     $Facname=$_POST['fac_name'];
     $Fage=$_POST['fac_age'];
     $Fgender=$_POST['fac_gender'];
     $Femail=$_POST['fac_email'];
     $Fphone=$_POST['fac_phone'];
     $Fadd=$_POST['fac_add'];
     $Fdepartment=$_POST['department'];
     $Fsemester=$_POST['semester'];
     
     $Fpass=$_POST['pass'];
 
     $sql="select department,semester from tbl_faculty where department='$Fdepartment' and  semester='$Fsemester'";
     $tb=getDatas($sql);
     if($tb==null){
     
 $sql="INSERT INTO tbl_faculty(faculty_name,age,gender,email,phone_no,address,department,semester,fac_img) VALUES ('$Facname','$Fage','$Fgender','$Femail','$Fphone','$Fadd','$Fdepartment','$Fsemester','$fname')";
     
     setDatas($sql);
     
  $sql="INSERT INTO tbl_login(username,password,user_type,status) VALUES ('$Femail','$Fpass','faculty','0')";
     
     setDatas($sql);
     msgbox("Successfully Registered!");
     nextPage("login.php");
 }
     else{
         msgbox("Data Exist..");
     }
}
}
}
?>