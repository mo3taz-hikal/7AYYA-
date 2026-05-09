<?php
session_start();
include('config.php');

// الجزء الخاص بمعالجة بيانات اللوج إن
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE BINARY username = '$user' AND BINARY password = '$pass'";
    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);

    if($count == 1) {
        $user_data = mysqli_fetch_assoc($result);
        
        // حفظ بيانات الجلسة للربط مع صفحة الـ balance
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['role'] = $user_data['role'];

        // 1. إعادة الرصيد لـ 100 جنيه تلقائياً عند كل دخول
        mysqli_query($conn, "UPDATE users SET balance = 100 WHERE id = '" . $user_data['id'] . "'");

        // 2. استعادة ملف alazhar.html لو اتمسح (لو لسه بتستخدمه)
        $file_to_restore = 'alazhar.html';
        if (!file_exists($file_to_restore)) {
            file_put_contents($file_to_restore, "<h1>تم استعادة الملف!</h1>");
        }

        header("location: index.php");
        exit();
    } else {
        echo "<script>alert('خطأ في البيانات');</script>";
    }
}
?>

<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>تسجيل الدخول - 7ayya</title>
    <link rel="stylesheet" href="pretty.css" />
    <style>
        /* ستايل صندوق التاسك للأتاكر */
        .task-box {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border: 1px solid #ffeeba;
            border-radius: 8px;
            margin: 20px auto;
            width: 80%;
            text-align: right;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .task-title { font-weight: bold; color: #721c24; display: block; margin-bottom: 5px; }
        .hint { font-size: 0.9em; color: #555; font-style: italic; }
    </style>
  </head>
  <body class="style back2">
    <div class="head">
        <a href="form.php" class="h1"><h1>7ayya-حيّ</h1></a>
    </div>
    <hr />

    <div class="task-box">
        <span class="task-title">🚩 مهمة المخترق (Attacker Mission):</span>
        1. سجل دخول بحسابك العادي.<br>
        2. اذهب لصفحة المحفظة (Balance).<br>
        3. استغل ثغرة <b>Race Condition</b> لسحب مبلغ أكبر من رصيدك الحالي.<br>
        <span class="hint">ملاحظة: "عند الدخول سيتم تصفير رصيدك لـ 100 جنيه لتبدأ الهجوم من جديد."</span>
    </div>

    <form class="login_body" action="form.php" method="POST">
        <h2 style="text-align: center;">تسجيل الدخول</h2>
        <label>اسم المستخدم:</label>
        <input class="button2" type="text" name="username" required />
        <br /><br />
        <label>كلمة المرور:</label>
        <input class="button2" type="password" name="password" required />
        <br /><br />
        <input class="button2" type="submit" value="تسجيل دخول" style="background: #28a745; color: white; cursor: pointer;" />
        <input class="button2" type="reset" value="مسح" />
    </form>
  </body>
</html>