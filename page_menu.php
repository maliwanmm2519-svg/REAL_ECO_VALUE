<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

// เพิ่มเมนู
if(isset($_POST['submit'])){
    $menu_name = trim($_POST['menu_name']);
    $link = trim($_POST['link']);
    $menu_status = trim($_POST['menu_status']);

    $sql = "INSERT INTO table_menu (menu_name, link, menu_status) VALUES (?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$menu_name, $link, $menu_status]);

    echo "<script>
        alert('บันทึกเมนูสำเร็จ!');
        window.location='page_menu.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการเมนู - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">
    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">เพิ่มเมนู</h4>
            <hr>

            <!-- ฟอร์มเพิ่มเมนู -->
            <form method="POST">
                <div class="mb-3 row">
                    <label for="menu_name" class="col-sm-3 col-form-label">ชื่อเมนู</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="menu_name" placeholder="-กรุณาระบุชื่อเมนู-" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="link" class="col-sm-3 col-form-label">ลิงก์</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="link" placeholder="-กรุณาระบุลิงก์-" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">สถานะการใช้งาน</label>
                    <div class="col-sm-8 d-flex align-items-center gap-3">
                    </div>
                </div>

                <!-- ปุ่มบันทึกและล้างข้อมูล -->
                <div class="mb-3 row">
                    <div class="col-sm-8 offset-sm-3">
                        <input type="submit" name="submit" class="btn btn-solid theme-success" value="บันทึกข้อมูล">
                        <input type="reset" name="reset" class="btn btn-solid theme-warning" value="ล้าง">
                    </div>
                </div>
            </form>

            <!-- ตารางรายการเมนู -->
            <hr>
            <h4 class="mb-3">รายการเมนู</h4>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>                        
                            <th>ชื่อเมนู</th>
                            <th>Link</th>
                            <th>Status</th>
                            <th>Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM table_menu";
                        $res = $conn->query($sql);
                        while($arr = $res->fetch()){
                        ?>
                        <tr>                           
                            <td><?php echo htmlspecialchars($arr['menu_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['link'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($arr['menu_status']); ?></td>
                            <td class="text-nowrap">
                                <a href="delete_menu.php?id=<?php echo $arr['menu_id']; ?>"
                                   class="btn btn-solid theme-danger"
                                   onclick="return confirm('คุณแน่ใจว่าต้องการลบเมนูนี้หรือไม่');">Delete</a>
                                <a href="page_edit_menu.php?id=<?php echo $arr['menu_id']; ?>"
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