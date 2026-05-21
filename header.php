<?php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>News Management System</title>
</head>
<body>
<h2>News Management System</h2>
<a href="dashboard.php">Dashboard</a> |
<a href="add_category.php">إضافة فئة</a> |
<a href="categories.php">عرض الفئات</a> |
<a href="add_news.php">إضافة خبر</a> |
<a href="news.php">عرض جميع الأخبار</a> |
<a href="deleted_news.php">عرض الأخبار المحذوفة</a> |
<a href="logout.php">تسجيل الخروج</a>
<hr>
