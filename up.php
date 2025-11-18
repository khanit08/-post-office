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
</html>+
<?php
// รวมไฟล์เชื่อมต่อฐานข้อมูล
include 'config.php';

if (isset($_POST['save'])) {
    $id = $_POST['id'];

    // รับข้อมูลจากฟอร์ม
    $sender_name = $_POST['sender_name'];
    $sender_house_no = $_POST['sender_house_no'];
    $sender_village = $_POST['sender_village'];
    $sender_alley = $_POST['sender_alley'];
    $sender_subdistrict = $_POST['sender_subdistrict'];
    $sender_district = $_POST['sender_district'];
    $sender_province = $_POST['sender_province'];
    $sender_phone = $_POST['sender_phone'];

    $receiver_name = $_POST['receiver_name'];
    $receiver_house_no = $_POST['receiver_house_no'];
    $receiver_village = $_POST['receiver_village'];
    $receiver_alley = $_POST['receiver_alley'];
    $receiver_subdistrict = $_POST['receiver_subdistrict'];
    $receiver_district = $_POST['receiver_district'];
    $receiver_province = $_POST['receiver_province'];
    $receiver_phone = $_POST['receiver_phone'];

    // อัปเดตข้อมูลหรือเพิ่มข้อมูลใหม่
    try {
        if ($id) {
            // อัปเดตข้อมูล
            $query = "UPDATE addresses SET 
                sender_name='$sender_name', sender_house_no='$sender_house_no', sender_village='$sender_village', 
                sender_alley='$sender_alley', sender_subdistrict='$sender_subdistrict', sender_district='$sender_district', 
                sender_province='$sender_province', sender_phone='$sender_phone',
                receiver_name='$receiver_name', receiver_house_no='$receiver_house_no', receiver_village='$receiver_village', 
                receiver_alley='$receiver_alley', receiver_subdistrict='$receiver_subdistrict', receiver_district='$receiver_district', 
                receiver_province='$receiver_province', receiver_phone='$receiver_phone'
                WHERE id=$id";
            $conn->query($query);
        } else {
            // เพิ่มข้อมูลใหม่
            $query = "INSERT INTO addresses 
                (sender_name, sender_house_no, sender_village, sender_alley, sender_subdistrict, sender_district, sender_province, sender_phone,
                receiver_name, receiver_house_no, receiver_village, receiver_alley, receiver_subdistrict, receiver_district, receiver_province, receiver_phone) 
                VALUES 
                ('$sender_name', '$sender_house_no', '$sender_village', '$sender_alley', '$sender_subdistrict', '$sender_district', '$sender_province', '$sender_phone',
                '$receiver_name', '$receiver_house_no', '$receiver_village', '$receiver_alley', '$receiver_subdistrict', '$receiver_district', '$receiver_province', '$receiver_phone')";
            $conn->query($query);
        }

        // แจ้งเตือนเมื่อบันทึกสำเร็จ
        echo "<script>
                Swal.fire({
                    title: 'สำเร็จ!',
                    text: 'บันทึกข้อมูลเรียบร้อยแล้ว',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'index.php';
                });
              </script>";
    } catch (Exception $e) {
        // แจ้งเตือนหากเกิดข้อผิดพลาด
        echo "<script>
                Swal.fire({
                    title: 'ผิดพลาด!',
                    text: 'เกิดข้อผิดพลาดในการบันทึกข้อมูล',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'index.php';
                });
              </script>";
    }
}
?>
