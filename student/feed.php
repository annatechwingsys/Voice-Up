<?php
session_start();
include("top.php");
include("../shares/db/mydatabase.inc");
date_default_timezone_set('Asia/Calcutta');

?>

<head>
<style>
 body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('../temp/img/bgvox2.png') no-repeat center center/cover;
            color: #0f172a;
        }

.container {
    width: 80%;
    margin: 30px auto;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #222;
}

.add-btn {
    display: block;
    width: fit-content;
    margin: 0 auto 20px;
    background: #007BFF;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
    margin-bottom: 15px;
    padding: 20px;
}

.card img {
    width: 100%;
    max-width: 200px;
    border-radius: 8px;
    margin-top: 10px;
}

.card h3 {
    margin: 0;
    color: #333;
}

.card .meta {
    color: gray;
    font-size: 14px;
}

.card .status {
    float: right;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    color: #fff;
}

.status.Pending {
    background-color: orange;
}
.status.Resolved {
    background-color: green;
}
.status.InProgress {
    background-color: #17a2b8;
}

.card p {
    margin-top: 10px;
    font-size: 15px;
    color: #333;
}

.date {
    font-size: 13px;
    color: #888;
    margin-top: 8px;
}
</style>
</head>

<body>
    <br><br><br><br><br><br><br>
<div class="container">
    <h2>Submit Complaint or Suggestion</h2>
    <a href="add_comp.php" class="add-btn">New Complaint/Suggestion</a>

    <?php
    
$sql = "SELECT * FROM tbl_comp ORDER BY created_at DESC";
$tbl = getDatas($sql);
    if ($tbl == null) {
        echo "<center><h3>No complaints or suggestions yet.</h3></center>";
    } else {
        foreach ($tbl as $row) {
            $id = $row[0];
            $student_id = $row[1];
            $type = $row[2];
            $date = $row[3];
            $status = ucfirst($row[4]);
            $content = htmlspecialchars($row[5]);
            $proof = $row[6];
            $anonymous = $row[7];
            $created = $row[8];

            if ($anonymous == 1 ) {
                $user = "Anonymous";
            } else {
                // Fetch student name if not anonymous
                $q = "SELECT stud_name FROM tbl_student WHERE student_id='$student_id'";
                $t2 = getDatas($q);
                $user = $t2 ? $t2[0][0] : "Unknown";
            }

            echo "<div class='card'>";
            echo "<h3>$type <span class='status $status'>$status</span></h3>";
            echo "<div class='meta'>$user</div>";
            
            if ($proof != "" && file_exists("../uploads/$proof")) {
                echo "<img src='../uploads/$proof' alt='proof image'>";
            }

            echo "<p>$content</p>";
            echo "<div class='date'>".date('F d, Y', strtotime($created))."</div>";
            echo "</div>";
        }
    }
    ?>
</div>
</body>
</html>
