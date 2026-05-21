<?php
include "config.php";
include "header.php";
$categories = mysqli_query($conn, "SELECT * FROM categories");
if (isset($_POST["add"])) {
    $title = $_POST["title"];
    $category_id = $_POST["category_id"];
    $details = $_POST["details"];
    $user_id = $_SESSION["user_id"];
    $image = "";
    if ($_FILES["image"]["name"] != "") {
        $image = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }
    $query = "INSERT INTO news (title, category_id, details, image, user_id) VALUES ('$title', '$category_id', '$details', '$image', '$user_id')";
    mysqli_query($conn, $query);
    header("Location: news.php");
    exit();
}
?>
<h3>إضافة خبر</h3>
<form method="post" enctype="multipart/form-data">
<label>عنوان الخبر</label><br><input type="text" name="title" required><br><br>
<label>الفئة</label><br>
<select name="category_id" required>
<?php while ($cat = mysqli_fetch_assoc($categories)): ?>
<option value="<?php echo $cat["id"]; ?>"><?php echo $cat["name"]; ?></option>
<?php endwhile; ?>
</select><br><br>
<label>تفاصيل الخبر</label><br><textarea name="details" required></textarea><br><br>
<label>صورة الخبر</label><br><input type="file" name="image"><br><br>
<button type="submit" name="add">إضافة</button>
</form>
<?php include "footer.php"; ?>
