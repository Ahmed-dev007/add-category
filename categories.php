<?php

session_start();

include("db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: dashboard.php");
    exit();
}

$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .category {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            width: 300px;
        }

        .category img {
            width: 200px;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<h2>All Categories</h2>
<a href="AddCategory.php">Add New Category</a>
<br><br>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<div class='category'>";
        echo "<h3>" . $row['title'] . "</h3>";

        if (!empty($row['image'])) {
            echo "<img src='uploads/" . $row['image'] . "'>";
        }

        echo "</div>";
    }

} else {
    echo "<p>No categories found.</p>";
}

?>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>