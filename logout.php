<?php
session_start();
$_SESSION = array(); // يمسح كل بيانات المصفوفة
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/'); // يمسح الكوكي من المتصفح نفسه
}
session_destroy(); // يدمر الجلسة على السيرفر
header("location: form.php");
exit();
?>