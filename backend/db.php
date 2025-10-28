<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../backend/db.php";

if (!isset($pdo)) {
    die("Không thể load biến \$pdo — kiểm tra lại đường dẫn db.php");
}

echo "Kết nối thành công!";
exit;
