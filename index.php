<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

// ดึงข้อมูลทั้งหมดของผู้รับ
$query = $conn->query("SELECT * FROM addresses");
$result = $query->fetchAll(PDO::FETCH_ASSOC); // ดึงข้อมูลแบบ Array
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลัก - รายการผู้รับ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">รายการผู้รับ</h1>
    <a href="form.php" class="btn btn-success mb-3">เพิ่มข้อมูลผู้รับ</a>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ชื่อผู้ส่ง</th>
                <th>บ้านเลขที่</th>
                <th>หมู่บ้าน</th>
                <th>ซอย</th>
                <th>ตำบล</th>
                <th>อำเภอ</th>
                <th>จังหวัด</th>
                <th>เบอร์โทร</th>
                <th>การจัดการ</th>
                <th>ชื่อผู้รับ</th>
                <th>บ้านเลขที่</th>
                <th>หมู่บ้าน</th>
                <th>ซอย</th>
                <th>ตำบล</th>
                <th>อำเภอ</th>
                <th>จังหวัด</th>
                <th>เบอร์โทร</th>
                <th>การจัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row): ?>
                <tr> 
                     <td><?= htmlspecialchars($row['sender_name']) ?></td>
                    <td><?= htmlspecialchars($row['sender_house_no']) ?></td>
                    <td><?= htmlspecialchars($row['sender_village']) ?></td>
                    <td><?= htmlspecialchars($row['sender_alley']) ?></td>
                    <td><?= htmlspecialchars($row['sender_subdistrict']) ?></td>
                    <td><?= htmlspecialchars($row['sender_district']) ?></td>
                    <td><?= htmlspecialchars($row['sender_province']) ?></td>
                    <td><?= htmlspecialchars($row['sender_phone']) ?></td>

                    <td><?= htmlspecialchars($row['receiver_name']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_house_no']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_village']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_alley']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_subdistrict']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_district']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_province']) ?></td>
                    <td><?= htmlspecialchars($row['receiver_phone']) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td>
                        <a href="form.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                        <a href="delete.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                           onclick="return confirm('ยืนยันการลบข้อมูลนี้?')">ลบ</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
