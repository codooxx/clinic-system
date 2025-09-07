<?php
session_start();
require_once("includes/db.php");

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// التاريخ اليوم
$today = date("Y-m-d");

// عدد المرضى اليوم
$sql = "SELECT COUNT(*) as total FROM patients WHERE DATE(created_at) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$patients_today = $stmt->get_result()->fetch_assoc()['total'];

// عدد الزيارات اليوم
$sql = "SELECT COUNT(*) as total FROM visits WHERE DATE(visit_date) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$visits_today = $stmt->get_result()->fetch_assoc()['total'];

// إجمالي الدخل اليوم
$sql = "SELECT COALESCE(SUM(amount),0) as total FROM billing WHERE DATE(created_at) = ? AND status='PAID'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$income_today = $stmt->get_result()->fetch_assoc()['total'];

// الاستردادات اليوم
$sql = "SELECT COALESCE(SUM(amount),0) as total FROM billing WHERE DATE(created_at) = ? AND status='REFUND'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$refund_today = $stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <style>
    body { font-family: Tahoma, Arial; background:#f8f9fa; }
    .card { margin: 15px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .card h3 { font-size: 28px; font-weight: bold; }
    .header { padding:20px; background:#007bff; color:#fff; text-align:center; border-radius: 0 0 12px 12px; }
  </style>
</head>
<body>
  <div class="header">
    <h2>📊 لوحة التحكم</h2>
  </div>
  
  <div class="container mt-4">
    <div class="row text-center">
      <div class="col-md-3">
        <div class="card p-3">
          <h5>المرضى اليوم</h5>
          <h3><?= $patients_today ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <h5>الزيارات اليوم</h5>
          <h3><?= $visits_today ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <h5>الدخل اليوم</h5>
          <h3><?= $income_today ?> ج</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <h5>الاستردادات</h5>
          <h3><?= $refund_today ?> ج</h3>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
