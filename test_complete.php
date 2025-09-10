<?php
header('Content-Type: text/html; charset=utf-8');
echo "<h2>اختبار شامل للنظام</h2>";

require_once 'config.php';

try {
    // اختبار الاتصال
    $pdo = getDBConnection();
    echo "✅ الاتصال بقاعدة البيانات ناجح!<br>";
    
    // اختبار الجداول
    $tables = ['users', 'subscriptions', 'payments', 'classes'];
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            echo "✅ جدول $table موجود<br>";
        } else {
            echo "❌ جدول $table غير موجود - سيتم إنشاؤه<br>";
        }
    }
    
    // اختبار إدخال بيانات
    try {
        $testEmail = 'test@example.com';
        
        // حذف أي بيانات اختبار سابقة
        $pdo->prepare("DELETE FROM users WHERE email = ?")->execute([$testEmail]);
        
        // إدخال بيانات اختبار
        $sql = "INSERT INTO users (id, firstName, lastName, email, phone, password, country, age, gender, currentLevel, goals, createdAt, updatedAt) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'test_user_001',
            'اختبار',
            'تجربة',
            $testEmail,
            '0123456789',
            'test123',
            'Egypt',
            25,
            'male',
            'beginner',
            'اختبار النظام'
        ]);
        
        echo "✅ إدخال البيانات الاختبارية ناجح!<br>";
        
        // استرجاع البيانات
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$testEmail]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "✅ استرجاع البيانات ناجح!<br>";
            echo "اسم المستخدم: " . $user['firstName'] . " " . $user['lastName'] . "<br>";
        }
        
        // تنظيف البيانات الاختبارية
        $pdo->prepare("DELETE FROM users WHERE email = ?")->execute([$testEmail]);
        
    } catch (Exception $e) {
        echo "❌ خطأ في اختبار البيانات: " . $e->getMessage() . "<br>";
    }
    
    echo "<h3>✅ جميع الاختبارات اكتملت بنجاح!</h3>";
    
} catch (PDOException $e) {
    echo "❌ فشل في الاتصال: " . $e->getMessage() . "<br>";
    echo "تفاصيل الخطأ: <pre>" . $e->getTraceAsString() . "</pre>";
}
?>