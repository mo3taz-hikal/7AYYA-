<?php
session_start();
// القفل الأمني: لو أي حد حاول يدخل الصفحة دي وهو مش "admin" هيطرد
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<h1 style='color:red; text-align:center; margin-top:100px;'>⚠️ خطأ 403: غير مسموح لك بدخول منطقة المديرين!</h1>");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير 👑</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; text-align: center; }
        .admin-box { background: white; width: 50%; margin: 50px auto; padding: 30px; border-radius: 15px; border: 2px solid gold; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .danger-zone { border: 2px dashed red; padding: 20px; margin-top: 20px; border-radius: 10px; }
        input[type="text"] { width: 80%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; }
        input[type="submit"] { background: red; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="admin-box">
        <h1>لوحة تحكم المشرف 👑</h1>
        <p>أهلاً بك يا <strong><?php echo $_SESSION['user']; ?></strong>، أنت الآن تملك كامل الصلاحيات.</p>
        
        <div class="danger-zone">
            <h3>⚠️ منطقة الإجراءات المتقدمة:</h3>
            <p>يمكنك حذف أي صفحة من السيرفر بكتابة اسمها فقط (مثلاً: test.php)</p>
            
            <form action="delete_action.php" method="POST">
                <input type="text" name="file_name" placeholder="ادخل اسم الملف المراد حذفه نهائياً...">
                <br>
                <input type="submit" value="تنفيذ أمر الحذف">
            </form>
        </div>
        
        <br>
        <a href="index.php">العودة للرئيسية</a>
    </div>
    <div style="background:#e3f2fd; padding:10px; margin-top:20px; border:1px solid #2196f3;">
    <h3>جلب تفاصيل المسجد من سيرفر خارجي (API):</h3>
    <form method="GET" action="check_proxy.php">
        <input type="text" name="url" placeholder="ادخل رابط الـ API (مثلاً: https://api.mosque.com/data)">
        <input type="submit" value="جلب البيانات">
    </form>
</div>

</body>
</html>