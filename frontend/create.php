<?php
require_once "../backend/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $address = trim($_POST['address']);

  if ($fullname === "" || $email === "") {
    $error = "Vui lòng nhập đầy đủ họ tên và email!";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO students (fullname, email, phone, address) VALUES (?, ?, ?, ?)");
      $stmt->execute([$fullname, $email, $phone, $address]);
      header("Location: index.php");
      exit;
    } catch (PDOException $e) {
      $error = "Lỗi: " . $e->getMessage();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Thêm sinh viên</title></head>
<body>
  <h2>Thêm sinh viên</h2>
  <a href="index.php">← Quay lại</a>
  <br><br>
  <?php if ($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
  <form method="post">
    Họ tên: <input type="text" name="fullname"><br><br>
    Email: <input type="email" name="email"><br><br>
    Điện thoại: <input type="text" name="phone"><br><br>
    Địa chỉ: <input type="text" name="address"><br><br>
    <button type="submit">Lưu</button>
  </form>
</body>
</html>
