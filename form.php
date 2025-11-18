<?php
include 'config.php';

$id = $_GET['id'] ?? '';
$sender_name = $sender_house_no = $sender_village = $sender_alley = $sender_subdistrict = $sender_district = $sender_province = $sender_phone = '';
$receiver_name = $receiver_house_no = $receiver_village = $receiver_alley = $receiver_subdistrict = $receiver_district = $receiver_province = $receiver_phone = '';

if ($id) {
    $result = $conn->query("SELECT * FROM addresses WHERE id = $id");
    $row = $result->fetch_assoc();
    extract($row);
}

$provinces = ['กรุงเทพฯ', 'เชียงใหม่', 'ภูเก็ต', 'ขอนแก่น', 'นครราชสีมา', 'ราชบุรี'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่ม/แก้ไขข้อมูล</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center"><?= $id ? 'แก้ไขข้อมูล' : 'เพิ่มข้อมูล' ?></h1>
    <form action="up.php" method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">

        <!-- ผู้ส่ง -->
        <h3>ข้อมูลผู้ส่ง</h3>
        <div class="mb-3">
            <label for="sender_name" class="form-label">ชื่อผู้ส่ง</label>
            <input type="text" name="sender_name" class="form-control" value="<?= $sender_name ?>" required>
        </div>
        <div class="mb-3">
            <label for="sender_house_no" class="form-label">บ้านเลขที่</label>
            <input type="text" name="sender_house_no" class="form-control" value="<?= $sender_house_no ?>" required>
        </div>
        <div class="mb-3">
            <label for="sender_village" class="form-label">หมู่บ้าน</label>
            <input type="text" name="sender_village" class="form-control" value="<?= $sender_village ?>">
        </div>
        <div class="mb-3">
            <label for="sender_alley" class="form-label">ซอย</label>
            <input type="text" name="sender_alley" class="form-control" value="<?= $sender_alley ?>">
        </div>
        <div class="mb-3">
            <label for="sender_subdistrict" class="form-label">ตำบล</label>
            <input type="text" name="sender_subdistrict" class="form-control" value="<?= $sender_subdistrict ?>">
        </div>
        <div class="mb-3">
            <label for="sender_district" class="form-label">อำเภอ</label>
            <input type="text" name="sender_district" class="form-control" value="<?= $sender_district ?>">
        </div>
        <div class="mb-3">
            <label for="sender_province" class="form-label">จังหวัด</label>
            <select name="sender_province" class="form-control">
                <?php foreach ($provinces as $p): ?>
                    <option value="<?= $p ?>" <?= $sender_province == $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="sender_phone" class="form-label">เบอร์โทรผู้ส่ง</label>
            <input type="text" name="sender_phone" class="form-control" value="<?= $sender_phone ?>" required>
        </div>

        <!-- ผู้รับ -->
        <h3>ข้อมูลผู้รับ</h3>
        <div class="mb-3">
            <label for="receiver_name" class="form-label">ชื่อผู้รับ</label>
            <input type="text" name="receiver_name" class="form-control" value="<?= $receiver_name ?>" required>
        </div>
        <div class="mb-3">
            <label for="receiver_house_no" class="form-label">บ้านเลขที่</label>
            <input type="text" name="receiver_house_no" class="form-control" value="<?= $receiver_house_no ?>" required>
        </div>
        <div class="mb-3">
            <label for="receiver_village" class="form-label">หมู่บ้าน</label>
            <input type="text" name="receiver_village" class="form-control" value="<?= $receiver_village ?>">
        </div>
        <div class="mb-3">
            <label for="receiver_alley" class="form-label">ซอย</label>
            <input type="text" name="receiver_alley" class="form-control" value="<?= $receiver_alley ?>">
        </div>
        <div class="mb-3">
            <label for="receiver_subdistrict" class="form-label">ตำบล</label>
            <input type="text" name="receiver_subdistrict" class="form-control" value="<?= $receiver_subdistrict ?>">
        </div>
        <div class="mb-3">
            <label for="receiver_district" class="form-label">อำเภอ</label>
            <input type="text" name="receiver_district" class="form-control" value="<?= $receiver_district ?>">
        </div>
        <div class="mb-3">
            <label for="receiver_province" class="form-label">จังหวัด</label>
            <select name="receiver_province" class="form-control">
                <?php foreach ($provinces as $p): ?>
                    <option value="<?= $p ?>" <?= $receiver_province == $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="receiver_phone" class="form-label">เบอร์โทรผู้รับ</label>
            <input type="text" name="receiver_phone" class="form-control" value="<?= $receiver_phone ?>" required>
        </div>

        <button type="submit" name="save" class="btn btn-primary">บันทึก</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>
</body>
</html>
