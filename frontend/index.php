<?php
// Bật hiển thị lỗi để dễ debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kết nối DB
require_once "../backend/db.php";

// Thử truy vấn
try {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Student Manager</title>
</head>
<body>
  <h2>Danh sách sinh viên</h2>
  <a href="create.php">+ Thêm sinh viên</a>
  <br><br>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Địa chỉ</th><th>Hành động</th>
    </tr>
    <?php if (empty($students)): ?>
      <tr><td colspan="6">Chưa có sinh viên nào</td></tr>
    <?php else: ?>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= htmlspecialchars($s['fullname']) ?></td>
          <td><?= htmlspecialchars($s['email']) ?></td>
          <td><?= htmlspecialchars($s['phone']) ?></td>
          <td><?= htmlspecialchars($s['address']) ?></td>
          <td>
            <a href="edit.php?id=<?= $s['id'] ?>">Sửa</a> |
            <a href="delete.php?id=<?= $s['id'] ?>">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </table>
</body>
</html>
