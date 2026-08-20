<?php

session_start();

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h2>Welcome <?php echo $_SESSION['name']; ?>!</h2>

    <?php

    if ($_SESSION['role'] == "admin") {
        echo "<h3>You are an Admin</h3>";
        echo "<p>You can access the Admin Dashboard.</p>";
        echo "<br>";
        echo "<a href='AddCategory.php'>Add Category</a>";
        echo "<br><br>";
        echo "<a href='categories.php'>View Categories</a>";
    }

    elseif ($_SESSION['role'] == "user") {
        echo "<h3>You are a User</h3>";
        echo "<p>You can access the User Dashboard.</p>";
    }

    ?>
    <br><br>
    <a href="logout.php">Logout</a>
</body>
</html>