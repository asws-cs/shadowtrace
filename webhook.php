<?php
/**
 * webhook.php - معالج البيانات من JavaScript
 * يستقبل البيانات من payload.js ويحفظها في الملفات
 */

// تفعيل عرض الأخطاء للتdebug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// السماح بطلبات CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json; charset=utf-8');

// معالجة طلبات OPTIONS (لـ CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // الحصول على البيانات المرسلة
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);
    
    // معلومات أساسية عن الطلب
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $timestamp = date('Y-m-d H:i:s');
    
    // فتح ملف data.txt للحفظ
    $data_file = fopen('data.txt', 'a');
    
    if ($data && is_array($data)) {
        fwrite($data_file, "=" . str_repeat("=", 60) . "=\n");
        fwrite($data_file, "📅 وقت الاستلام: $timestamp\n");
        fwrite($data_file, "🌐 عنوان IP: $ip_address\n");
        fwrite($data_file, "💻 متصفح المستخدم: $user_agent\n");
        fwrite($data_file, "📊 نوع البيانات: " . ($data['type'] ?? 'غير معروف') . "\n");
        fwrite($data_file, "-". str_repeat("-", 58) . "-\n");
        
        switch ($data['type']) {
            case 'page_visit':
                fwrite($data_file, "🔍 زيارة الصفحة الأولى\n");
                fwrite($data_file, "🖥️  نظام التشغيل: " . ($data['platform'] ?? 'غير معروف') . "\n");
                fwrite($data_file, "🗣️  اللغة: " . ($data['language'] ?? 'غير معروف') . "\n");
                fwrite($data_file, "📱 دقة الشاشة: " . ($data['screen'] ?? 'غير معروف') . "\n");
                fwrite($data_file, "🌍 المنطقة الزمنية: " . ($data['timezone'] ?? 'غير معروف') . "\n");
                break;
                
            case 'location':
                fwrite($data_file, "🎯 بيانات الموقع الجغرافي\n");
                if (isset($data['location']) && is_array($data['location'])) {
                    $loc = $data['location'];
                    fwrite($data_file, "📍 خط العرض: " . ($loc['latitude'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "📍 خط الطول: " . ($loc['longitude'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "🎯 الدقة: " . ($loc['accuracy'] ?? 'غير معروف') . " متر\n");
                    
                    // رابط خرائط جوجل
                    if (isset($loc['latitude']) && isset($loc['longitude'])) {
                        $maps_url = "https://maps.google.com/?q={$loc['latitude']},{$loc['longitude']}";
                        fwrite($data_file, "🗺️  خرائط جوجل: $maps_url\n");
                    }
                }
                
                if (isset($data['device']) && is_array($data['device'])) {
                    $device = $data['device'];
                    fwrite($data_file, "📟 معلومات الجهاز:\n");
                    fwrite($data_file, "   ├─ المتصفح: " . (isset($device['userAgent']) ? substr($device['userAgent'], 0, 100) . "..." : 'غير معروف') . "\n");
                    fwrite($data_file, "   ├─ النظام: " . ($device['platform'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   ├─ اللغة: " . ($device['language'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   ├─ الشاشة: " . ($device['screen'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   └─ المنطقة: " . ($device['timezone'] ?? 'غير معروف') . "\n");
                }
                break;
                
            case 'form_submit':
                fwrite($data_file, "📝 بيانات النموذج المقدمة:\n");
                if (isset($data['formData']) && is_array($data['formData'])) {
                    $form = $data['formData'];
                    fwrite($data_file, "   👤 الاسم الكامل: " . ($form['fullName'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   🎂 العمر: " . ($form['age'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   📞 رقم الهاتف: " . ($form['phone'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   📧 البريد الإلكتروني: " . ($form['email'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   🎓 المؤهل العلمي: " . ($form['education'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   💼 الوظيفة المتقدم لها: " . ($form['position'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   🔥 حالة التدخين: " . ($form['smoking'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   📋 الخبرات السابقة: " . ($form['experience'] ?? 'غير معروف') . "\n");
                    fwrite($data_file, "   📄 ملاحظات إضافية: " . ($form['cv'] ?? 'غير معروف') . "\n");
                }
                
                if (isset($data['location']) && is_array($data['location'])) {
                    $loc = $data['location'];
                    fwrite($data_file, "   📍 الموقع: {$loc['latitude']}, {$loc['longitude']}\n");
                }
                break;
                
            default:
                fwrite($data_file, "📦 بيانات غير معروفة:\n");
                fwrite($data_file, print_r($data, true) . "\n");
                break;
        }
        
        fwrite($data_file, "=" . str_repeat("=", 60) . "=\n\n");
        fclose($data_file);
        
        // إرجاع رد نجاح
        echo json_encode([
            'status' => 'success', 
            'message' => 'تم استلام البيانات بنجاح',
            'timestamp' => $timestamp
        ]);
    } else {
        fclose($data_file);
        http_response_code(400);
        echo json_encode([
            'status' => 'error', 
            'message' => 'بيانات غير صالحة'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error', 
        'message' => 'الطريقة غير مسموحة'
    ]);
}
?>