<?php

include_once("../shares/db/mydatabase.inc");
  ?>
<head>
    <style>
    
 .nav-bar {
  position: fixed;
  top: 0;                
  left: 0;
  width: 100%;           
  z-index: 1050;         
  background: #fff;      
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);  
        
}

    </style>
        <meta charset="utf-8">
        <title>LifeSure - Life Insurance Website Template</title>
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
    </head>

<!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light"> 
                    <a href="#" class="navbar-brand p-0">
                        <h1 class="text-primary mb-0"><i class="fab fa-slack me-2"></i>VOXERA.</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-0 mx-lg-auto">
                            <a href="fac_home.php" class="nav-item nav-link active">Home</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">Student</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="new_student.php" class="dropdown-item">New Registration</a>
                                    <a href="approved_std.php" class="dropdown-item">Approved Students</a>
                                    
                                </div>
                            </div>
 <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">Complaints</span>
                                </a>
                                <div class="dropdown-menu">
                                      <?php
    $sql="select * from tbl_category";
    $tbl=getDatas($sql);
    foreach($tbl as $row){
    ?>
                                    <a href="complaint.php?mode=<?php echo $row[1];?>" class="dropdown-item"><?php echo $row[1];?></a>
                                    <?php
    }
                                    ?>
                                    
                                </div>
                            </div>                            
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">Suggestions</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="suggestion.php" class="dropdown-item">Add</a>
                                    <a href="view_suggestion.php" class="dropdown-item">view</a>
                                    
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">My Account</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="fac_profile.php" class="dropdown-item">Profile</a>
                                    <a href="changepassword.php" class="dropdown-item">Change Password</a>
                                    <a href="../common/login.php" class="dropdown-item">Log Out</a>
                                    
                                </div>
                            </div>
                            
                            
                        </div>
                    </div>
                    
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->





 