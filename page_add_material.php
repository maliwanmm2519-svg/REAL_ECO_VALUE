<?php
// MENU: เพิ่มประเภทของเก่า
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

if(isset($_POST['submit'])){
    $name = trim($_POST['name']);

    $sql = "INSERT INTO material (material_name) VALUES (?)";
    $res = $conn->prepare($sql);
    $res->execute([$name]);

    echo "<script>
        alert('บันทึกข้อมูลเรียบร้อยแล้ว');
        window.location='page_add_material.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มประเภทของเก่า - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">
    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">♻️ เพิ่มประเภทของเก่า</h4>
            <hr>

            <!-- ฟอร์มเพิ่มประเภทของเก่า -->
            <form method="POST" name="add_material">
                <div class="mb-3 row">
                    <label for="name" class="col-sm-3 col-form-label">ชื่อประเภท</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="name" placeholder="กรอกชื่อประเภทของเก่า" maxlength="100" required>
                    </div>
                </div>

                <!-- ปุ่มบันทึกและล้างข้อมูล -->
                <div class="mb-3 row">
                    <div class="col-sm-8 offset-sm-3">
                        <input type="submit" name="submit" class="btn btn-solid theme-success" value="เพิ่ม">
                        <input type="reset" name="reset" class="btn btn-solid theme-warning" value="ล้าง">
                    </div>
                </div>
            </form>

            <!-- ตารางประเภทของเก่า -->
            <hr>
            <h4 class="mb-3">รายการประเภทของเก่า</h4>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อประเภท</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM material";
                        $res = $conn->query($sql);
                        while($arr = $res->fetch()){
                        ?>
                        <tr>
                            <td><?php echo $arr['id']; ?></td>
                            <td><?php echo htmlspecialchars($arr['material_name'] ?? ''); ?></td>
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