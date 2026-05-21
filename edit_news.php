<?php
include "config.php";
include "header.php";
$id = $_GET["id"];
$news_result = mysqli_query($conn, "SELECT * FROM news WHERE id='$id'");
$news = mysqli_fetch_assoc($news_result);
$categories = mysqli_query($conn, "SELECT * FROM categories");
if (isset($_POST["update"])) {
    $title = $_POST["title"];
    $category_id = $_POST["category_id"];
    $details = $_POST["details"];
    $image = $news["image"];
    if ($_FILES["image"]["name"] != "") {
        $image = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }
    $query = "UPDATE news SET title='$title', category_id='$category_id', details='$details', image='$image' WHERE id='$id'";
    mysqli_query($conn, $query);
    header("Location: news.php");
    exit();
}
?>
<h3>تعديل الخبر</h3>
<form method="post" enctype="multipart/form-data">
<label>عنوان الخبر</label><br><input type="text" name="title" value="<?php echo $news["title"]; ?>" required><br><br>
<label>الفئة</label><br>
<select name="category_id" required>
<?php while ($cat = mysqli_fetch_assoc($categories)): ?>
<option value="<?php echo $cat["id"]; ?>" <?php if ($cat["id"] == $news["category_id"]) echo "selected"; ?>><?php echo $cat["name"]; ?></option>
<?php endwhile; ?>
</select><br><br>
<label>تفاصيل الخبر</label><br><textarea name="details" required><?php echo $news["details"]; ?></textarea><br><br>
<label>صورة الخبر</label><br><input type="file" name="image"><br><br>
<button type="submit" name="update">تعديل</button>
</form>
<?php include "footer.php"; ?>
