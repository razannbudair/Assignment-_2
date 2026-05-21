<?php
include "config.php";
include "header.php";
$query = "SELECT news.*, categories.name AS category_name, users.name AS user_name
          FROM news
          JOIN categories ON news.category_id = categories.id
          JOIN users ON news.user_id = users.id WHERE news.status='active'";
$result = mysqli_query($conn, $query);
?>
<h3>Dashboard</h3>
<p>Welcome <?php echo $_SESSION["user_name"]; ?></p>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>عنوان الخبر</th><th>الفئة</th><th>التفاصيل</th><th>الصورة</th><th>المستخدم</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?php echo $row["id"]; ?></td><td><?php echo $row["title"]; ?></td><td><?php echo $row["category_name"]; ?></td><td><?php echo $row["details"]; ?></td>
<td><?php if ($row["image"] != ""): ?><img src="uploads/<?php echo $row["image"]; ?>" width="80"><?php endif; ?></td>
<td><?php echo $row["user_name"]; ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include "footer.php"; ?>
