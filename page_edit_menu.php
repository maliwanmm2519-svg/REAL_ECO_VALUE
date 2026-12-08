<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

if(isset($_POST['submit'])) {

$menu_id = $_GET['id'];
$menu_name = $_POST['menu_name'];
$link = $_POST['link'];
$menu_status = $_POST['menu_status'];

$sql = "UPDATE table_menu SET
    menu_name = ?,
    link = ?,
    menu_status = ?
    WHERE menu_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$menu_name, $link, $menu_status, $menu_id]);

echo "<script>
    alert('แก้ไขเมนูสำเร็จ!');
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
    <title>แก้ไขเมนู - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">
    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            
            <h4 class="mb-3">แก้ไขเมนู</h4>
            <hr>

            <?php
            $sql = "SELECT * FROM table_menu WHERE menu_id = ?";
            $res = $conn->prepare($sql);
            $res->execute([$_GET['id'] ?? 0]);
            $arr = $res->fetch();
            if(!$arr){
                echo "ไม่พบข้อมูลเมนู";
                exit();
            }
            ?>

            
            <form action="?id=<?php echo $arr['menu_id']; ?>" method="POST">
                <div class="mb-3 row">
                    <label for="menu_name" class="col-sm-3 col-form-label">ชื่อเมนู</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="menu_name" value="<?php echo htmlspecialchars($arr['menu_name']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="link" class="col-sm-3 col-form-label">ลิงก์</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="link" value="<?php echo htmlspecialchars($arr['link']); ?>" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="menu_status" class="col-sm-3 col-form-label">สถานะการใช้งาน</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="menu_status">
                            <option value="on" <?php if($arr['menu_status'] == 'on') echo 'selected'; ?>>ON</option>
                            <option value="off" <?php if($arr['menu_status'] == 'off') echo 'selected'; ?>>OFF</option>
                        </select>
                    </div>
                </div>

                
                <div class="mb-3 row">
                    <div class="col-sm-8 offset-sm-3">
                        <input type="submit" name="submit" class="btn btn-solid theme-success" value="บันทึกข้อมูล">
                        <input type="reset" name="reset" class="btn btn-solid theme-warning" value="ล้าง">
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>