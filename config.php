<?php
$host = 'localhost'; 
$dbname = 'pai'; 
$username = 'root'; 
$password = ''; 

try {
    // สร้างการเชื่อมต่อ PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // ตั้งค่า PDO ให้โยนข้อผิดพลาดในรูปแบบ Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // แจ้งเตือนเมื่อเชื่อมต่อสำเร็จ (เฉพาะตอนทดสอบ)
    // echo "Connected successfully";
} catch (PDOException $e) {
    // แสดงข้อผิดพลาดหากเชื่อมต่อไม่สำเร็จ
    die("Connection failed: " . $e->getMessage());
}
?>
