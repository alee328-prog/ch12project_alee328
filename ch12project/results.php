<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Email Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Student Email Search Results</h1>

    <?php
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        
        $email = isset($_POST['student_email']) ? trim($_POST['student_email']) : '';
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        if ($email === '') {
            echo "<div class='message'>No email address was provided.</div>";
        } else {
            
            $conn = mysqli_connect("localhost", "root", "mysql", "taus_data");

            if (!$conn) {
                
                echo "<div class='message'>Database connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</div>";
            } else {
                
                $email_safe = mysqli_real_escape_string($conn, $email);
                $sql = "SELECT firstName, lastName, email 
                        FROM tbl_student 
                        WHERE email = '$email_safe'";

                $result = mysqli_query($conn, $sql);

                
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $fullName = $row['firstName'] . ' ' . $row['lastName'];
                    $emailOut = $row['email'];

                    echo "<div class='message'>";
                    echo "Student found: " . htmlspecialchars($fullName) . " (" . htmlspecialchars($emailOut) . ")";
                    echo "</div>";
                } else {
                    echo "<div class='message'>No student was found with the email address " . htmlspecialchars($email) . ".</div>";
                }

                if ($result) {
                    mysqli_free_result($result);
                }
                mysqli_close($conn);
            }
        }
    } else {
        echo "<div class='message'>Please submit the form from the search page.</div>";
    }
    ?>

   
    <p><a href="index.php">Return to search page</a></p>
</body>
</html>
