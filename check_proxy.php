<?php
if (isset($_GET['url'])) {
    $url = $_GET['url'];

    // استخدام cURL عشان نجبر السيرفر يروح يكلم الرابط
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);

    if(curl_errno($ch)){
        echo 'خطأ من السيرفر: ' . curl_error($ch);
    } else {
        echo "<h3>المحتوى الذي تم جلبه:</h3>";
        echo "<textarea style='width:100%; height:200px; background:#f4f4f4;'>";
        echo htmlspecialchars($response); // عشان يظهر الكود كـ نص
        echo "</textarea>";
    }
    curl_close($ch);
} else {
    echo "برجاء إدخال رابط للفحص.";
}
?>