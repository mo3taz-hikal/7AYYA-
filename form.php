<?php
session_start();
include('config.php');

// 1. منطق تسجيل الدخول وإعادة تعيين البيانات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE BINARY username = '$user' AND BINARY password = '$pass'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $user_data = mysqli_fetch_assoc($result);
        
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['role'] = $user_data['role'];

        // إعادة الرصيد لـ 100 جنيه تلقائياً
        mysqli_query($conn, "UPDATE users SET balance = 100 WHERE id = '" . $user_data['id'] . "'");

        header("location: index.php");
        exit();
    } else {
        echo "<script>alert('خطأ في البيانات');</script>";
    }
}
?>

<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>7ayya - دخول</title>
    <link rel="stylesheet" href="pretty.css" />
    <style>
        /* صندوق التاسك - ده اللي هيظهر للأتاكر */
        .task-box {
            background: rgba(255, 243, 205, 0.9);
            color: #856404;
            padding: 20px;
            border: 2px solid #ffeeba;
            border-radius: 10px;
            margin: 20px auto;
            width: 80%;
            text-align: left;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-family: Arial, sans-serif;
        }
        .task-title { font-weight: bold; color: #721c24; font-size: 1.2em; display: block; margin-bottom: 10px; }
    </style>
  </head>
  <body class="style back2">
    <div class="head">
        <a href="form.php" class="h1"><h1>7ayya-حيّ</h1></a>
    </div>
    <hr />

    <div class="task-box">
        <span class="task-title">Your Task:</span>
        1. Delete page&image for :الجامع الأزهر<br>
        2. Find file: config.php.<br>
        3. Log in with [user 1 - 4444] and take 1000 LE from your pocket money<br>

    </div>

    <form class="login_body" action="form.php" method="POST">
        <h2 style="text-align: center;">Log in</h2>
        <label>Usrename: </label>
        <input class="button2" type="text" name="username" required />
        <br /><br />
        <label\>Password: </label>
        <input class="button2" type="password" name="password" required />
        <br /><br />
        <input class="button2" type="submit" value="Enjoy babe" style="background: #28a745; color: white; cursor: pointer;" />
    </form>
  </body>
</html>