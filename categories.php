<?php
include "config.php";
include "header.php";
$query = "SELECT * FROM categories";
$result = mysqli_query($conn, $query);
?>
<h3>عرض الفئات</h3>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>اسم الفئة</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr><td><?php echo $row["id"]; ?></td><td><?php echo $row["name"]; ?></td></tr>
<?php endwhile; ?>
</table>
<?php include "footer.php"; ?>
