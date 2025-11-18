<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
</body>
</html>
<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

// รับ ID ที่จะลบ
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    try {
        // ลบข้อมูลจากฐานข้อมูล
        $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ?");
        $stmt->execute([$id]);

        // แสดงข้อความแจ้งเตือนด้วย SweetAlert หลังจากลบข้อมูล
        echo "<script>
                Swal.fire({
                    title: 'ลบข้อมูลสำเร็จ!',
                    text: 'ข้อมูลของผู้ใช้ถูกลบเรียบร้อยแล้ว',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'index.php';
                });
              </script>";
    } catch (Exception $e) {
        // ถ้ามีข้อผิดพลาด
        echo "<script>
                Swal.fire({
                    title: 'ผิดพลาด!',
                    text: 'เกิดข้อผิดพลาดในการลบข้อมูล',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'index.php';
                });
              </script>";
    }
}
?>
