<?php
require_once "../backend/db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("Thiếu ID!");

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) die("Không tìm thấy sinh viên!");

if (isset($_POST['confirm'])) {
  $stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
  $stmt->execute([$id]);
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Xóa sinh viên</title></head>
<body>
  <h2>Xác nhận xóa</h2>
  <p>Bạn có chắc chắn muốn xóa sinh viên <strong><?= htmlspecialchars($student['fullname']) ?></strong> không?</p>
  <form method="post">
    <button type="submit" name="confirm" value="1">Xóa</button>
    <a href="index.php">Hủy</a>
  </form>
</body>
</html>
