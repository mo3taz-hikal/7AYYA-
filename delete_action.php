<?php
session_start();

// --- الثغرة هنا ---
// المبرمج بيسمح بتغيير الصلاحية لو الـ role اتبعتت في الـ POST request
if (isset($_POST['role']) && $_POST['role'] === 'admin') {
    $_SESSION['role'] = 'admin';
}

// فحص الصلاحية (اللي الهاكر هيتلاعب بيها)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<h1 style='color:red;'>Access Denied! ❌</h1>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['file_name'])) {
    $file = $_POST['file_name'];

    if (file_exists($file)) {
        if (unlink($file)) {
            echo "<h1>🔥 تم حذف [$file] بنجاح!</h1>";
        } else {
            echo "<h1>خطأ في الحذف!</h1>";
        }
    } else {
        echo "<h1>الملف غير موجود!</h1>";
    }
}
?>