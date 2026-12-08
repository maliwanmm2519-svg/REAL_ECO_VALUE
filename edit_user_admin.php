<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

// ดึงข้อมูลสมาชิกจาก ID
$id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM user WHERE id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$arr = $res->fetch();

if (!$arr) {
    header("Location: page_add_user_admin.php");
    exit();
}

if(isset($_POST['submit'])) {

$id = $_GET['id'];
$username = $_POST['username'];
$password = $_POST['password'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$point = $_POST['point'];

$sql = "UPDATE user SET 
    username='$username',
    password='$password',
    fullname='$fullname',
    phone='$phone',
    point='$point',
    date=NOW()
    WHERE id='$id'";

$conn->exec($sql);

echo "<script>
    alert('แก้ไขข้อมูลสมาชิกเรียบร้อยแล้ว!');
    window.location='page_add_user_admin.php';
</script>";
exit();

}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสมาชิก - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8FAFC; color: #334155;">
    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">
            <h4 class="mb-3">✏️ แก้ไขข้อมูลสมาชิก</h4>
            <hr>

            <!-- ฟอร์มแก้ไขสมาชิก -->
            <form action="?id=<?php echo $arr['id']; ?>" method="POST" name="edit_user">
                <div class="mb-3 row">
                    <label  for="username" class="col-sm-3 col-form-label">Username</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($arr['username']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  for="password" class="col-sm-3 col-form-label">รหัสผ่านใหม่</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" name="password" value="<?php echo htmlspecialchars($arr['password']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  for="fullname" class="col-sm-3 col-form-label">ชื่อ-สกุล</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($arr['fullname']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="phone" class="col-sm-3 col-form-label">เบอร์โทร</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($arr['phone']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="point" class="col-sm-3 col-form-label">Point</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="point" value="<?php echo htmlspecialchars($arr['point']); ?>" required>
                    </div>
                </div>

                <!-- ปุ่มจัดการ -->
                <div class="mb-3 row">
                    <div class="col-sm-8 offset-sm-3">
                        <input type="submit" name="submit" class="btn-solid theme-success" value="บันทึก">
                        <input type="reset" name="reset" class="btn-solid theme-warning" value="ล้าง">
                        <a href="page_add_user_admin.php" class="btn-solid theme-danger">ยกเลิก</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>