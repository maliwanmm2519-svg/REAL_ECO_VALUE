<?php
// MENU: แก้ไขข้อมูลส่วนตัว
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login_user.php");
    exit();
}
include("config.php");
$id = $_SESSION['id'];

// แก้ไขข้อมูลสมาชิก
if(isset($_POST['update'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];

    $sql = "UPDATE user SET
            username = ?,
            password = ?,
            fullname = ?,
            phone = ?,
            date = NOW()
            WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$username, $password, $fullname, $phone, $id]);

    echo "<script>
        alert('แก้ไขข้อมูลสมาชิกเรียบร้อยแล้ว!');
        window.location='userpage_content.php';
    </script>";
    exit();
}

// ดึงข้อมูลสมาชิก
$sql = "SELECT * FROM user WHERE id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$arr = $res->fetch();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูล</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f8fafc;">

<div class="container-fluid p-3">
    <div class="card shadow-sm p-3">

        <h4>แก้ไขข้อมูลส่วนตัว</h4>
        <hr>
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username"
                value="<?php echo htmlspecialchars($arr['username']);?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">รหัสผ่านใหม่</label>
               <input class="form-control" type="text" name="password" placeholder="Password"  pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" 
                title="รหัสผ่านต้องมีอย่างน้อย 8 ตัว และประกอยด้วย ตัวอักษร, ตัวเลข และอักขระพิเศษ (เช่น @ # $ !)"  value="<?php echo htmlspecialchars($arr['password']);?>">
            </div>

            <div class="mb-3">
                <label class="form-label">ชื่อ-สกุล</label>
                <input type="text" class="form-control" name="fullname"
                value="<?php echo htmlspecialchars($arr['fullname']);?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input type="text" class="form-control" name="phone"
                value="<?php echo htmlspecialchars($arr['phone']);?>" maxlength="10" required>
            </div>

            <input type="submit" name="update" class="btn btn-success" value="บันทึกข้อมูล">
            <input type="reset" name="reset" class="btn btn-warning" value="ล้าง">

        </form>

    </div>
</div>

</body>
</html>