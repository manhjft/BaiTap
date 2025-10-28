<?php
require_once "../backend/db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("Thiếu ID!");

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) die("Không tìm thấy sinh viên!");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $address = trim($_POST['address']);

  if ($fullname === "" || $email === "") {
    $error = "Vui lòng nhập đầy đủ họ tên và email!";
  } else {
    $stmt = $pdo->prepare("UPDATE students SET fullname=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->execute([$fullname, $email, $phone, $address, $id]);
    header("Location: index.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Sửa sinh viên</title></head>
<body>
  <h2>Sửa sinh viên</h2>
  <a href="index.php">← Quay lại</a>
  <br><br>
  <?php if ($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
  <form method="post">
    Họ tên: <input type="text" name="fullname" value="<?= htmlspecialchars($student['fullname']) ?>"><br><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>"><br><br>
    Điện thoại: <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>"><br><br>
    Địa chỉ: <input type="text" name="address" value="<?= htmlspecialchars($student['address']) ?>"><br><br>
    <button type="submit">Lưu thay đổi</button>
  </form>
</body>
</html>
