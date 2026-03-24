<?php
/**
 * ip.php - جمع معلومات العنوان IP والبيانات الأساسية
 * يقوم بحفظ عنوان IP الضحية ومعلومات المتصفح
 */

// تحديد عنوان IP الضحية
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ipaddress = $_SERVER['HTTP_CLIENT_IP'] . "\r\n";
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'] . "\r\n";
} else {
    $ipaddress = $_SERVER['REMOTE_ADDR'] . "\r\n";
}

// معلومات المتصفح
$useragent = " User-Agent: ";
$browser = $_SERVER['HTTP_USER_AGENT'];
$timestamp = date('Y-m-d H:i:s');

// فتح ملف IP للحفظ
$file = 'ip.txt';
$victim = "IP: ";
$fp = fopen($file, 'a');

// كتابة البيانات في الملف
fwrite($fp, "=" . str_repeat("=", 50) . "=\n");
fwrite($fp, "📅 الوقت: $timestamp\n");
fwrite($fp, $victim);
fwrite($fp, $ipaddress);
fwrite($fp, $useragent);
fwrite($fp, $browser . "\n");
fwrite($fp, "=" . str_repeat("=", 50) . "=\n\n");

// إغلاق الملف
fclose($fp);
?>
