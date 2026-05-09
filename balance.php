<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("location: form.php");
    exit();
}

$user_name = $_SESSION['user'];
$query = "SELECT balance FROM users WHERE username = '$user_name'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$balance = $row['balance'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>محفظتك الإلكترونية</title>
    <style>
        body { font-family: Arial; text-align: center; background: #f4f4f4; }
        .box { background: white; width: 300px; margin: 100px auto; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .balance { font-size: 24px; color: green; font-weight: bold; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>مرحباً <?php echo $_SESSION['user']; ?></h2>
        <p>رصيدك الحالي هو:</p>
        <div class="balance"><?php echo $balance; ?> جنيه</div>
        
       <form action="withdraw.php" method="POST">
    <label for="amount">أدخل المبلغ المراد سحبه:</label><br>
    <input type="number" name="amount" id="amount" placeholder="مثلاً: 50" required 
           style="padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc;">
    <br>
    <button type="submit">تأكيد عملية السحب</button>
</form>
        <br>
        <a href="index.php">العودة للرئيسية</a>
    </div>
</body>
</html>