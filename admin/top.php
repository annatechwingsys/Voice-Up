<?php  
//include("top.php");
include_once("../shares/db/mydatabase.inc");
?>
<head>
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
                            <a href="index.html" class="nav-item nav-link active">Home</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">Users</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="view_faculty.php" class="dropdown-item">Faculty</a>
                                    <a href="view_students.php" class="dropdown-item">Student</a>
                                    <a href="approved_faculty.php" class="dropdown-item">Approved Faculty</a>
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">Category</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="category.php" class="dropdown-item">Add</a>
                                    <a href="view_category.php" class="dropdown-item">View</a>
                                    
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
                                    <span class="dropdown-toggle">Confidentials</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="confidential.php?mode=harassment" class="dropdown-item">harassment</a>
                                    <a href="confidential.php?mode=ragging" class="dropdown-item">ragging</a>
                                    <a href="confidential.php?mode=other" class="dropdown-item">other</a>
                                    
                                </div>
                            </div>                           
                            <a href="suggestion.php" class="nav-item nav-link">Suggestions</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                    <span class="dropdown-toggle">My Account</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="changepassword.php" class="dropdown-item">Change password</a>
                                    <a href="../common/login.php" class="dropdown-item">Logout</a>
                                    
                                </div>
                            </div>
                        
                           
                        </div>
                    </div>
                   
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->





 