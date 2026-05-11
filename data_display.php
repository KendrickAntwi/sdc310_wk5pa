<?php session_start(); ?>
<html>
    <head>
        <title>Kendrick Antwi Wk 5 Performance Assessment</title>
    </head>

    <body>
        <h2>The Name in the Cookie is: <?php echo $_COOKIE['name']; ?></h2>
        <h2>The Birthdate in the Session is: <?php echo $_SESSION['dob']; ?></h2>
        <br>
        <a href="data_entry.php">Back to Data Entry Page</a>
    </body>
</html>