<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

// รับ ID หากมี (กรณีแก้ไข)
$id = $_GET['id'] ?? '';  // ใช้ ??: เพื่อตั้งค่า default เป็นค่าว่าง หากไม่มี id
$sender_name = $sender_house_no = $sender_village = $sender_alley = $sender_subdistrict = $sender_district = $sender_province = $sender_phone = '';
$receiver_name = $receiver_house_no = $receiver_village = $receiver_alley = $receiver_subdistrict = $receiver_district = $receiver_province = $receiver_phone = '';

if ($id) {
    // ดึงข้อมูลจากฐานข้อมูลสำหรับแก้ไข
    $query = $conn->prepare("SELECT * FROM addresses WHERE id = :id");
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $row = $query->fetch(PDO::FETCH_ASSOC); // ใช้ fetch(PDO::FETCH_ASSOC) แทน fetch_assoc()

    if ($row) { // ตรวจสอบว่า query คืนค่ามาหรือไม่
        $sender_name = $row['sender_name'];
        $sender_house_no = $row['sender_house_no'];
        $sender_village = $row['sender_village'];
        $sender_alley = $row['sender_alley'];
        $sender_subdistrict = $row['sender_subdistrict'];
        $sender_district = $row['sender_district'];
        $sender_province = $row['sender_province'];
        $sender_phone = $row['sender_phone'];

        $receiver_name = $row['receiver_name'];
        $receiver_house_no = $row['receiver_house_no'];
        $receiver_village = $row['receiver_village'];
        $receiver_alley = $row['receiver_alley'];
        $receiver_subdistrict = $row['receiver_subdistrict'];
        $receiver_district = $row['receiver_district'];
        $receiver_province = $row['receiver_province'];
        $receiver_phone = $row['receiver_phone'];
    }
}

// รายการจังหวัด
$provinces = ['กรุงเทพฯ', 'เชียงใหม่', 'ภูเก็ต', 'ขอนแก่น', 'นครราชสีมา'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'แก้ไขข้อมูล' : 'เพิ่มข้อมูล' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center"><?= $id ? 'แก้ไขข้อมูล' : 'เพิ่มข้อมูล' ?></h1>
    <form action="process.php" method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">

        <h3>ข้อมูลผู้ส่ง</h3>
        <div class="mb-3">
            <label class="form-label">ชื่อผู้ส่ง</label>
            <input type="text" name="sender_name" class="form-control" value="<?= htmlspecialchars($sender_name) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">บ้านเลขที่</label>
            <input type="text" name="sender_house_no" class="form-control" value="<?= htmlspecialchars($sender_house_no) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">หมู่บ้าน</label>
            <input type="text" name="sender_village" class="form-control" value="<?= htmlspecialchars($sender_village) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">ซอย</label>
            <input type="text" name="sender_alley" class="form-control" value="<?= htmlspecialchars($sender_alley) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">ตำบล</label>
            <input type="text" name="sender_subdistrict" class="form-control" value="<?= htmlspecialchars($sender_subdistrict) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">อำเภอ</label>
            <input type="text" name="sender_district" class="form-control" value="<?= htmlspecialchars($sender_district) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">จังหวัด</label>
            <select name="sender_province" class="form-control">
                <?php foreach ($provinces as $province): ?>
                    <option value="<?= $province ?>" <?= $sender_province == $province ? 'selected' : '' ?>><?= $province ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">เบอร์โทร</label>
            <input type="text" name="sender_phone" class="form-control" value="<?= htmlspecialchars($sender_phone) ?>" required>
        </div>

        <h3>ข้อมูลผู้รับ</h3>
        <div class="mb-3">
            <label class="form-label">ชื่อผู้รับ</label>
            <input type="text" name="receiver_name" class="form-control" value="<?= htmlspecialchars($receiver_name) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">บ้านเลขที่</label>
            <input type="text" name="receiver_house_no" class="form-control" value="<?= htmlspecialchars($receiver_house_no) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">หมู่บ้าน</label>
            <input type="text" name="receiver_village" class="form-control" value="<?= htmlspecialchars($receiver_village) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">ซอย</label>
            <input type="text" name="receiver_alley" class="form-control" value="<?= htmlspecialchars($receiver_alley) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">ตำบล</label>
            <input type="text" name="receiver_subdistrict" class="form-control" value="<?= htmlspecialchars($receiver_subdistrict) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">อำเภอ</label>
            <input type="text" name="receiver_district" class="form-control" value="<?= htmlspecialchars($receiver_district) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">จังหวัด</label>
            <select name="receiver_province" class="form-control">
                <?php foreach ($provinces as $province): ?>
                    <option value="<?= $province ?>" <?= $receiver_province == $province ? 'selected' : '' ?>><?= $province ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">เบอร์โทร</label>
            <input type="text" name="receiver_phone" class="form-control" value="<?= htmlspecialchars($receiver_phone) ?>" required>
        </div>

        <button type="submit" name="save" class="btn btn-primary">บันทึก</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>
</body>
</html>
