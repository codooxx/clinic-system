<?php
require_once("includes/db.php");

// تحديد مجلد النسخ الاحتياطية
$backup_dir = __DIR__ . "/backups";
if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

$message = "";

if (isset($_POST['backup'])) {
    $backup_file = $backup_dir . "/clinic_" . date("Y-m-d_H-i-s") . ".sql";
    $handle = fopen($backup_file, "w+");

    // جلب كل الجداول
    $tables = [];
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }

    foreach ($tables as $table) {
        // إنشاء الجدول
        $res = $conn->query("SHOW CREATE TABLE $table");
        $row = $res->fetch_assoc();
        fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n");
        fwrite($handle, $row['Create Table'] . ";\n\n");

        // البيانات
        $res = $conn->query("SELECT * FROM $table");
        while ($r = $res->fetch_assoc()) {
            $cols = array_map(fn($col) => "`$col`", array_keys($r));
            $vals = array_map(fn($val) => "'" . $conn->real_escape_string($val) . "'", array_values($r));
            fwrite($handle, "INSERT INTO `$table` (" . implode(",", $cols) . ") VALUES (" . implode(",", $vals) . ");\n");
        }
        fwrite($handle, "\n\n");
    }

    fclose($handle);
    $message = "✅ تم إنشاء نسخة احتياطية: " . basename($backup_file);
}

// جلب النسخ القديمة
$files = glob($backup_dir . "/*.sql");
usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>📦 النسخ الاحتياطية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4" style="max-width:720px;">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">📦 النسخ الاحتياطية</div>
    <div class="card-body">
      <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
      <?php endif; ?>

      <form method="post">
        <button name="backup" class="btn btn-success">➕ إنشاء نسخة احتياطية جديدة</button>
        <a href="reception/dashboard.php" class="btn btn-secondary">🔙 رجوع</a>
      </form>

      <hr>
      <h5>📂 النسخ السابقة</h5>
      <ul class="list-group">
        <?php if ($files): ?>
          <?php foreach ($files as $file): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= basename($file) ?>
              <a href="backups/<?= basename($file) ?>" download class="btn btn-sm btn-outline-primary">⬇️ تحميل</a>
            </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="list-group-item text-muted">📌 لا توجد نسخ احتياطية.</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>
</body>
</html>
