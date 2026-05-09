<?php
$conn = mysqli_connect("localhost", "root", "", "travel_db");
if (!$conn) { die("خطأ في الاتصال: " . mysqli_connect_error()); }
?>