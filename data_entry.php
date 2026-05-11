<?php
    session_start();

    //Give session entry an initial value
    if (!isset($_SESSION['dob'])) {
        $_SESSION['dob'] = "";
    }

    //Give cookie an initial value
    if (!isset($_COOKIE['name'])) {
        setcookie('name', "", time() + 3600, '/');
    }

    //If the user submitted the form, store the data
    if (isset($_POST['submit'])) {
        setcookie('name', $_POST['name'], time() + 3600, '/');
        $_SESSION['dob'] = $_POST['dob'];
    }
?>
<html>
    <head>
        <title>Kendrick Antwi Wk 5 Performance Assessment</title>
    </head>

    <body>
        <h2>Store your name in a cookie and birthdate in the Session</h2>
        <form method="POST">
            <label>Name: </label>
            <input type="text" name="name"
                value="<?php echo isset($_COOKIE['name']) ? $_COOKIE['name'] : ''; ?>"/>
            <br><br>
            <label>Date of Birth: </label>
            <input type="text" name="dob"
                value="<?php echo $_SESSION['dob']; ?>"/>
            <br><br>
            <input type="submit" name="submit" value="Submit"/>
        </form>
        <br>
        <a href="data_display.php">Show Data Display Page</a>
    </body>
</html>