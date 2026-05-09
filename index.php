<?php
session_start();
include 'config.php'; // تأكد إن ملف الاتصال بالداتابيز موجود هنا

// منع الكاش
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user'])) {
    header("location: form.php");
    exit();
}

// جلب الرصيد من الداتابيز
$user_name = $_SESSION['user'];
$query = "SELECT balance FROM users WHERE username = '$user_name'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$balance = $row['balance'] ?? 0; // لو مفيش رصيد هيعرض 0
?>

<script>
    if (window.performance && window.performance.navigation.type === 2) {
        location.reload();
    }
</script>

<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>7ayya-حيّ</title>
    <link rel="stylesheet" href="pretty.css" />
  </head>

  <body class="back style">
    <div>
      <a href="index.php" class="h1"><h1>7ayya-حيّ</h1></a>
      
      <div style="background: rgba(0,0,0,0.5); padding: 15px; border-radius: 10px; margin: 10px;">
        <span style="color: white; font-size: 18px;">Welcome, <?php echo $_SESSION['user']; ?> </span>
        
        <!-- الجزء بتاع عرض الرصيد -->
        <a href="balance.php" style="text-decoration: none;">
          <span style="color: #ffeb3b; font-weight: bold; margin-right: 20px; font-size: 20px;">
              💰 رصيدك: <?php echo $balance; ?> جنيه (اضغط للسحب)
          </span>
      </a>

        <a href="logout.php" class="login_button" style="margin-right: 10px;">Logout</a>
        
        <?php 
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            echo '<a href="admin_panel.php" style="background: gold; color: black; padding: 10px; border-radius: 5px; text-decoration: none; font-weight: bold; margin-right: 10px;">👑 admin panel</a>';
        }
        ?>
      </div>
    </div>

    <hr />

    <div class="div2">
      <!-- الكروت بتاعة المساجد زي ما هي -->
      <div class="card">
        <a href="mosque1.php" ><img src="mazallat.jpeg" alt="المظلات" class="mosque" /></a>
        <a href="mosque1.php"><p>مسجد الرحمن بالمظلات</p></a>
      </div>

      <div class="card">
        <a href="alazhar.html"><img src="azhar.jpeg" alt="الأزهر" class="mosque" /></a>
        <a href="alazhar.html"><p>الجامع الأزهر الشريف</p></a>
      </div>

      <div class="card">
        <a href="#"><img src="sa5ra.jpeg" alt="قبة الصخرة" class="mosque" /></a>
        <a href=""><p>مسجد قبة الصخرة</p></a>
      </div>

      <div class="card">
        <a href="#"><img src="aqsa.jpeg" alt="المسجد الأقصى" class="mosque" /></a>
        <a href=""><p>المسجد الأقصى</p></a>
      </div>

      <div class="card">
        <a href="#"><img src="amr.jpeg" alt="عمرو بن العاص" class="mosque" /></a>
        <a href=""><p>مسجد عمرو بن العاص</p></a>
      </div>
      
      <div class="card">
        <a href="#"><img src="nabawy.jpeg" alt="المسجد النبوي" class="mosque" /></a>
        <a href=""><p>المسجد النبوي</p></a>
      </div>

      <div class="card">
        <a href="#"><img src="ka3ba.jpeg" alt="بيت الله الحرام" class="mosque" /></a>
        <a href=""><p>بيت الله الحرام</p></a>
      </div>
    </div>
    
  </body>
</html>