<?php
// MENU: หน้าหลัก
session_start();
if (($_SESSION['role'] ?? '') !== 'user' || !isset($_SESSION['id'])) {
    header('Location: login_user.php');
    exit;
}
include('config.php');
$row = [];
if(isset($_SESSION['id'])){
    $id = $_SESSION['id'];

    $sql = "SELECT * FROM user WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลสมาชิกของคุณ</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f8fafc;">

<div class="container-fluid p-3">
    <div class="card shadow-sm p-3">

        <h4>ข้อมูลสมาชิก</h4>
        <hr>

        <p class="text-center">คะแนนสะสมปัจจุบัน</p>

        <div class="bg-light rounded p-4 text-center mb-4">
            <h1 class="text-success fw-bold">
                <?php echo htmlspecialchars($row['point'] ?? '0'); ?>
                <span class="fs-5">คะแนน</span>
            </h1>
        </div>

        <h5>ข้อมูลส่วนตัว</h5>
        <hr>

        <table class="table">
            <tr>
                <th>Username</th>
                <td><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>ชื่อ-สกุล</th>
                <td><?php echo htmlspecialchars($row['fullname'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>เบอร์โทร</th>
                <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>วันที่อัปเดต</th>
                <td><?php echo htmlspecialchars($row['date'] ?? '-'); ?></td>
            </tr>
        </table>

    </div>
</div>

</body>
</html>