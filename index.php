<?php
session_start();
require_once("includes/db.php");

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password=MD5('$password')";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        if ($user['role'] == 'doctor') {
            header("Location: doctor/dashboard.php");
        } else {
            header("Location: reception/dashboard.php");
        }
        exit;
    } else {
        $msg = "<div class='alert alert-danger text-center'>❌ اسم المستخدم أو كلمة المرور غير صحيحة</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول - عيادة د. مصطفى النور التشخيصية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #007bff, #00c6ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
      padding: 30px;
      width: 400px;
      text-align: center;
    }
    .clinic-name {
      font-weight: bold;
      color: #007bff;
    }
  </style>
</head>
<body>

<div class="login-box">
  <h3 class="clinic-name">🏥 عيادة د. مصطفى النور التشخيصية</h3>
  <p class="text-muted">تسجيل الدخول للنظام</p>
  <?php echo $msg; ?>
  <form method="POST">
    <div class="mb-3">
      <input type="text" name="username" class="form-control" placeholder="اسم المستخدم" required>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">دخول</button>
  </form>
</div>

</body>
</html>
