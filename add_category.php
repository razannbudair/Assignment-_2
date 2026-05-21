<?php
include "config.php";
include "header.php";
if (isset($_POST["add"])) {
    $name = $_POST["name"];
    $query = "INSERT INTO categories (name) VALUES ('$name')";
    mysqli_query($conn, $query);
    header("Location: categories.php");
    exit();
}
?>
<h3>إضافة فئة</h3>
<form method="post">
<label>اسم الفئة</label><br>
<input type="text" name="name" required><br><br>
<button type="submit" name="add">إضافة</button>
</form>
<?php include "footer.php"; ?>
