<?php
session_start();
include 'config.php';

// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    die("يجب تسجيل الدخول أولاً.");
}

$user_id = $_SESSION['user_id'];

// استقبال المبلغ والتأكد إنه رقم
$amount_to_withdraw = isset($_POST['amount']) ? intval($_POST['amount']) : 0;

$res = mysqli_query($conn, "SELECT balance FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($res);

echo "<!DOCTYPE html>
<html lang='ar' dir='rtl'>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f7; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .receipt { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; width: 350px; border-top: 5px solid #28a745; }
        .error-border { border-top: 5px solid #dc3545; }
        h2 { color: #333; margin-bottom: 20px; }
        .amount { font-size: 32px; font-weight: bold; color: #28a745; margin: 10px 0; }
        .balance { color: #666; margin-bottom: 25px; }
        .btn { background: #007bff; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block; transition: 0.3s; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class='receipt " . ($user['balance'] < $amount_to_withdraw ? "error-border" : "") . "'>";

if ($user && $user['balance'] >= $amount_to_withdraw && $amount_to_withdraw > 0) {
    
    // الثغرة الزمنية (Race Condition)
    usleep(200000); 

    $new_balance = $user['balance'] - $amount_to_withdraw;
    mysqli_query($conn, "UPDATE users SET balance = '$new_balance' WHERE id = '$user_id'");

    echo "<h2>✅ عملية ناجحة</h2>
          <div class='amount'>$amount_to_withdraw ج.م</div>
          <p class='balance'>تم سحب المبلغ بنجاح.<br>رصيدك الحالي الآن: <strong>$new_balance ج.م</strong></p>";
} else {
    echo "<h2>❌ فشلت العملية</h2>
          <p class='balance'>عذراً، رصيدك غير كافٍ أو المبلغ غير صحيح.<br>رصيدك الحالي: <strong>" . ($user['balance'] ?? 0) . " ج.م</strong></p>";
}

echo "    <br><a href='balance.php' class='btn'>العودة للمحفظة</a>
    </div>
</body>
</html>";
?>