<?php

// Database connection
$conn = new mysqli("localhost", "root", "rootroot", "casc_voiceup");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['mode'])) {
    $m = $_GET['mode'];
}

if (isset($_POST['update_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $new_status = $_POST['status'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE tbl_confidential SET status = ? WHERE confidential_id = ?");
    $stmt->bind_param("si", $new_status, $complaint_id);
    $stmt->execute();
    $stmt->close();

    // Optional: Redirect to refresh page
    header("Location: confidential.php?mode=" . $m);
    exit;
}

include("top.php");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Complaint View</title>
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

        select {
            border: 1px solid black;
            border-radius: 8px;
            width: 100px;
        }

        button {
            border: none;
            color: white;
            background-color: green;
            border-radius: 15px;
            margin-left: 40px;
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
            td:nth-of-type(3)::before { content: "District"; }
            td:nth-of-type(4)::before { content: "Phno"; }
            td:nth-of-type(5)::before { content: "Email"; }
        }

        .anonymous { background-color: beige; }

        h2 {
            color: blue;
            margin-left: 600px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<?php

$sql = "
    SELECT 
        c.confidential_id, 
        c.com_type, 
        c.date, 
        c.status, 
        c.content, 
        c.accust, 
        c.created_at,
        s.stud_name, 
        s.age, 
        s.email, 
        s.phone_no, 
        s.gender, 
        s.address, 
        s.department, 
        s.semester, 
        s.std_img
    FROM tbl_confidential AS c
    LEFT JOIN tbl_student AS s ON c.student_id = s.student_id 
    WHERE c.com_type = '$m'
    ORDER BY c.created_at DESC
";

$result = $conn->query($sql);
if ($result->num_rows == 0) {
    echo "<div style='position:relative;top:150px;color:red;left:620px;font-size:25px;'>RESULT NOT FOUND..</div>";
} else {
    echo "<br><br><h2>" . htmlspecialchars($m) . " Complaint</h2>";
    echo "<table>";
    echo "<tr>
            <th>Complaint Type</th>
            <th>Date</th>
            <th>Status</th>
            <th>Content</th>
            <th>Accused</th>
            <th>Created At</th>
            <th>Student Details</th>
        </tr>";

    // Loop through the results
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['com_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['content'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['accust']) . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
        echo "<td>
            <strong>Name:</strong> " . htmlspecialchars($row['stud_name']) . "<br>
            <strong>Age:</strong> " . htmlspecialchars($row['age']) . "<br>
            <strong>Email:</strong> " . htmlspecialchars($row['email']) . "<br>
            <strong>Phone:</strong> " . htmlspecialchars($row['phone_no']) . "<br>
            <strong>Gender:</strong> " . htmlspecialchars($row['gender']) . "<br>
            <strong>Department:</strong> " . htmlspecialchars($row['department']) . "<br>
            <strong>Semester:</strong> " . htmlspecialchars($row['semester']) . "<br>
        </td>";

        // Check if status is not "resolved" to show the update form
        if ($row['status'] != 'resolved') {
            echo "<td>
                    <form method='post' action=''>
                        <input type='hidden' name='complaint_id' value='" . $row['confidential_id'] . "'>
                        <select name='status'>
                            <option value='pending'" . ($row['status'] == 'pending' ? ' selected' : '') . ">Pending</option>
                            <option value='processing'" . ($row['status'] == 'processing' ? ' selected' : '') . ">Processing</option>
                            <option value='resolved'" . ($row['status'] == 'resolved' ? ' selected' : '') . ">Resolved</option>
                        </select>
                        <button type='submit' name='update_status'>Update</button>
                    </form>
                </td>";
        } else {
            echo "<td>------</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

$conn->close();

?>

</body>
</html>
