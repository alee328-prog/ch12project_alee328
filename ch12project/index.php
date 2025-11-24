<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chapter 12 Project: Student Email Lookup</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Chapter 12 Project: Student Email Lookup</h1>

    <p>Austyn Lee</p>

    <!-- Current date -->
    <p><?php echo date("F j, Y"); ?></p>

    <!-- Email search-->
    <form method="post" action="results.php">
        <label for="student_email">Student Email Address:</label>
        <input type="email" id="student_email" name="student_email" required>

        <input type="submit" value="Search">
    </form>
</body>
</html>
