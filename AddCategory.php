<?php

session_start();

include("db.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
</head>
<body>

<h2>Add New Category</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Category Name:</label><br>
    <input type="text" name="catName" required>
    <br><br>
    <label>Category Image:</label><br>
    <input type="file" name="catImage" accept="image/*" required>
    <br><br>
    <button type="submit" name="insertCatBtn">
        Add Category
    </button>

</form>

<?php

if (isset($_POST['insertCatBtn'])) {

    $catTitle = $_POST['catName'];
    $image = $_FILES['catImage']['name'];
    $tmpName = $_FILES['catImage']['tmp_name'];

    move_uploaded_file(
        $tmpName,
        "uploads/" . $image
    );

    $sql = "INSERT INTO categories (title, image)
            VALUES ('$catTitle', '$image')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Category Added Successfully');
                window.location.href='AddCategory.php';
              </script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>