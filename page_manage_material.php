
<?php
// MENU: จัดการจำนวนของเก่า
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

if(isset($_POST['action'])) {

$id = $_GET['id'];
$admin_id = $_SESSION['id'];
$amount = floatval($_POST['weight']);
$action = $_POST['action'];

// ดึงข้อมูลน้ำหนักปัจจุบัน
$sql_check = "SELECT * FROM material WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->execute([$id]);
$material = $stmt_check->fetch(PDO::FETCH_ASSOC);

if($material) {
    $current_weight = floatval($material['weight']);

    // กรณีเพิ่มน้ำหนัก
    if($action == 'add') {
        $new_weight = $current_weight + $amount;
        $sql_update = "UPDATE material SET weight = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->execute([$new_weight, $id]);

        // บันทึกประวัติ
        $sql_log = "INSERT INTO material_log (material_name, username, action, weight) VALUES (?, ?, ?, ?)";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->execute([$id, $admin_id, $action, $amount]);

        echo "<script>
            alert('เพิ่มน้ำหนักสำเร็จ!');
            window.location='page_manage_material.php';
        </script>";
    }

    // กรณีหักน้ำหนัก
    else if($action == 'deduct') {
        if($current_weight >= $amount) {
            $new_weight = $current_weight - $amount;
            $sql_update = "UPDATE material SET weight = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->execute([$new_weight, $id]);

            // บันทึกประวัติ
            $sql_log = "INSERT INTO material_log (material_name, username, action, weight) VALUES (?, ?, ?, ?)";
            $stmt_log = $conn->prepare($sql_log);
            $stmt_log->execute([$id, $admin_id, $action, $amount]);

            echo "<script>
                alert('หักน้ำหนักสำเร็จ!');
                window.location='page_manage_material.php';
            </script>";
        } else {
            echo "<script>
                alert('น้ำหนักคงเหลือไม่เพียงพอ!');
                window.location='page_manage_material.php';
            </script>";
        }
    }
}
}

$sql = "SELECT * FROM material";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการจำนวนของเก่า - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">

        <!-- การ์ดหลัก -->
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">♻️ ระบบจัดการจำนวนของเก่า (เพิ่ม / หัก)</h4>
            <hr>

            <!-- ตารางข้อมูลของเก่า -->
            <div class="table-responsive">
                <table class="table table-hover text-center mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ประเภทของเก่า</th>
                            <th>น้ำหนักคงเหลือ</th>
                            <th style="width: 310px;">จัดการจำนวน</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                            <td>
                                <span class="badge bg-success text-white px-3 py-2">
                                    <?php echo number_format($row['weight'], 2); ?> กก.
                                </span>
                            </td>
                            <td>
                                <form action="?id=<?php echo $row['id']; ?>" method="POST" class="d-flex gap-2">
                                    <input type="number" name="weight" class="form-control form-control-sm" placeholder="น้ำหนัก (กก.)" required min="0.01" step="0.01">
                                    <button type="submit" name="action" value="add" class="btn btn-outline-success btn-sm text-nowrap">+ เพิ่ม</button>
                                    <button type="submit" name="action" value="deduct" class="btn btn-outline-danger btn-sm text-nowrap">- หัก</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
