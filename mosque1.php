<?php
session_start();

// 1. أكواد منع الكاش (لازم تكون في الأول خالص)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 2. التحقق من الجلسة
if (!isset($_SESSION['user'])) {
    header("location: form.php");
    exit(); // بنوقف السكريبت هنا بس لو اليوزر مش مسجل
}
?>
<script>
    // لو اليوزر حاول يرجع لورا، الكود ده هيجبر الصفحة تعمل Refresh
    // ولما تعمل Refresh، كود الـ PHP اللي فوق هيقفشه ويطرده
    if (window.performance && window.performance.navigation.type === 2) {
        location.reload();
    }
</script>
<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>مسجد الرحمن بالمظلات</title>
    <link rel="stylesheet" href="pretty.css" />
    <link 
      href="https://fonts.googleapis.com/css2?family=Amiri&display=swap"
      rel="stylesheet"
      /> <!--call the font from google-->
  </head>
<body class="back3 style">
  
<div class="head">
    <div>
        <a href="index.php" class="h1"><h1 class="h1" style="margin: 0">7ayya-حي</h1></a>
    </div>

    <div>
        <?php if(isset($_SESSION['user'])): ?>
            <span style="color: white; margin-right: 10px;">Welcome, <?php echo $_SESSION['user']; ?></span>
           
        <?php else: ?>
             <a href="logout.php" class="login_button">Logout</a>
        <?php endif; ?>
    </div>
    </div>
    <hr />

    <h1 style="font-family: Amiri">مسجد الرحمن بالمظلات</h1>

    <div>
      <p class="p">
        لم يكن افتتاح مسجد الرحمن بالمظلات في فبراير 2026 حدثًا عاديًا في حي
        شبرا، بل كان لحظة استثنائية اختلطت فيها مشاعر الفرح بالدهشة، بعد رحلة
        طويلة من الصبر امتدت لما يقرب من 50 عامًا، تحوّل خلالها حلم أهالي
        المنطقة إلى واقع حيّ يزين سماء القاهرة بمآذنه الشاهقة.بدأت قصة المسجد في
        عام 1980، عندما وضعت جمعية الهداية الإسلامية حجر الأساس، معتمدة بشكل
        كبير على تبرعات الأهالي وجهودهم الذاتية.
      </p>
    </div>
  </body>
</html>
