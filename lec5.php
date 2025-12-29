<?php
session_start();

/*
نفترض أن:
$_SESSION['role'] = 'user' أو 'admin'
*/

// التحقق من تسجيل الدخول
if (!isset($_SESSION['role'])) {
    http_response_code(401);
    exit("Unauthorized access");
}

// السماح فقط بالقيم المعروفة
$allowedTypes = ['user', 'admin'];

$type = $_GET['type'] ?? '';

// منع أي قيمة غير متوقعة
if (!in_array($type, $allowedTypes)) {
    http_response_code(404);
    exit("Report not found");
}

// منع المستخدم العادي من تقارير المدير
if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Access denied");
}

// عرض التقرير المناسب
if ($type === 'user') {
    echo "User Report";
} elseif ($type === 'admin') {
    echo "Admin Report";
}
?>
