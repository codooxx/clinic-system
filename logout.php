<?php
session_start();

// مسح كل بيانات الجلسة
$_SESSION = [];
session_destroy();

// الرجوع لصفحة الدخول
header("Location: index.php");
exit;
