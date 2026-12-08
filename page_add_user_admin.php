<?php
// MENU: จัดการสมาชิก
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

if (isset($_POST['save']))
    {
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);
$fullname = trim($_POST['fullname']);
$phone = trim($_POST['phone']);
$point = 0;

// 1. ตรวจสอบว่ารหัสผ่านทั้ง 2 ช่องตรงกันหรือไม่
if ($password !== $confirm_password) {
    echo "<script>
        alert('รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน! กรุณากรอกใหม่อีกครั้ง');
        window.history.back();
    </script>";
    exit();
}

// 2. เช็กชื่อผู้ใช้ (Username) ซ้ำในระบบ
$chk = $conn->query("SELECT * FROM user WHERE username = '$username'")->fetch();
if ($chk) {
    echo "<script>
        alert('Username นี้มีผู้ใช้งานแล้ว กรุณาตั้งชื่ออื่น!');
        window.history.back();
    </script>";
    exit();
}

// 3. บันทึกข้อมูลพร้อมกำหนด role = 'user' และเด้งไปหน้า login_user.php
$sql = "INSERT INTO user (username, password, fullname, phone, point, role, date) 
        VALUES ('$username', '$password', '$fullname', '$phone', '$point', 'user', NOW())";

$conn->exec($sql);

echo "<script>
    alert('✅ สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ');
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
    <title>จัดการสมาชิก - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">
    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">👤 เพิ่มสมาชิกใหม่</h4>
            <hr>

            <!-- ฟอร์มเพิ่มสมาชิก -->
            <form method="POST" name="add_user_admin">
                <div class="mb-3 row">
                    <label for="username" class="col-sm-3 col-form-label">User</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="username" placeholder="ตั้งชื่อผู้ใช้งาน" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="password" class="col-sm-3 col-form-label">รหัสผ่าน</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="password" name="password" placeholder="Password"  pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" 
                         title="รหัสผ่านต้องมีอย่างน้อย 8 ตัว และประกอยด้วย ตัวอักษร, ตัวเลข และอักขระพิเศษ (เช่น @ # $ !)" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="confirm_password" class="col-sm-3 col-form-label">รหัสผ่าน</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="fullname" class="col-sm-3 col-form-label">ชื่อ-สกุล</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="fullname" placeholder="กรอกชื่อ-นามสกุล" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="username" class="col-sm-3 col-form-label">เบอร์โทร</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="phone" placeholder="กรอกเบอร์โทรศัพท์" required>
                    </div>
                </div>

                <!-- ปุ่มบันทึกและล้างข้อมูล -->
                <div class="mb-3 row">
                    <div class="col-sm-8 offset-sm-3">
                        <input type="submit" name="save" class="btn btn-solid theme-success" value="บันทึกข้อมูล">
                        <input type="reset" name="reset" class="btn btn-solid theme-warning" value="ล้าง">
                    </div>
                </div>
            </form>

            <!-- ตารางรายชื่อสมาชิก -->
            <hr>
            <h4 class="mb-3">รายชื่อสมาชิก</h4>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>ชื่อ-สกุล</th>
                            <th>รหัสผ่าน</th>
                            <th>เบอร์โทร</th>
                            <th>สิทธิ์</th>
                            <th>Point</th>
                            <th>Date</th>
                            <th>Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM user";
                        $res = $conn->query($sql);
                        while($arr = $res->fetch()){
                        ?>
                        <tr>
                            <td><?php echo $arr['id']; ?></td>
                            <td><?php echo htmlspecialchars($arr['username'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['fullname'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['password'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['phone'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['role'] ?? ''); ?></td>
                            <td><?php echo $arr['point']; ?></td>
                            <td><?php echo htmlspecialchars($arr['date'] ?? ''); ?></td>
                            <td class="text-nowrap">
                                <a href="delete_user.php?id=<?php echo $arr['id']; ?>"
                                   class="btn btn-solid theme-danger"
                                   onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลผู้ใช้นี้หรือไม่');">Delete</a>
                                <a href="edit_user_admin.php?id=<?php echo $arr['id']; ?>"
                                   class="btn btn-solid theme-warning">Edit</a>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>