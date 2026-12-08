<?php
// MENU: จัดการแต้มสมาชิก

include("config.php");
$sql = "SELECT * FROM user";
$result = $conn->query($sql);

if(isset($_POST['action'])) {
    
$id = $_GET['id'];
$amount = intval($_POST['point']);
$action = $_POST['action'];

// 1. ดึงข้อมูลแต้มปัจจุบันของสมาชิกคนนั้น
$sql_check = "SELECT * FROM user WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->execute([$id]);
$user = $stmt_check->fetch(PDO::FETCH_ASSOC);

if($user) {
    $current_point = intval($user['point']);

    if($action == 'add') {
        // กรณีเพิ่มแต้ม
        $new_point = $current_point + $amount;
        $sql_update = "UPDATE user SET point = ?, date = NOW() WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->execute([$new_point, $id]);

        echo "<script>
            alert('เพิ่มแต้มสำเร็จ! บวกเพิ่ม $amount คะแนน (ยอดรวม: $new_point คะแนน)');
            window.location='page_manage_point.php';
        </script>";
    } 
    else if($action == 'deduct') {
        // กรณีหักแต้ม (เช็คว่าแต้มพอให้หักไหม)
        if($current_point >= $amount) {
            $new_point = $current_point - $amount;
            $sql_update = "UPDATE user SET point = ?, date = NOW() WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->execute([$new_point, $id]);

            echo "<script>
                alert('หักแต้มสำเร็จ! หักออก $amount คะแนน (เหลือ: $new_point คะแนน)');
                window.location='page_manage_point.php';
            </script>";
        } else {
            echo "<script>
                alert('แต้มสะสมไม่เพียงพอ! (มีอยู่ $current_point คะแนน แต่ต้องการหัก $amount คะแนน)');
                window.location='page_manage_point.php';
            </script>";
        }
    }
} else {
    echo "<script>
        alert('ไม่พบข้อมูลสมาชิก!');
        window.location='page_manage_point.php';
    </script>";
}
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการแต้มสมาชิก - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">

        <!-- การ์ดหลัก -->
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">⚙️ ระบบจัดการแต้มสมาชิก (เพิ่ม / หักแต้ม)</h4>
            <hr>

            <!-- ตารางข้อมูลสมาชิก -->
            <div class="table-responsive">
                <table class="table table-hover text-center mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>ชื่อ-สกุล</th>
                            <th>แต้มคงเหลือ</th>
                            <th style="width: 310px;">จัดการแต้ม</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->rowCount() > 0) : ?>
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['fullname'] ?? ''); ?></td>
                            <td>
                                <span class="badge bg-success text-white px-3 py-2">
                                    <?php echo isset($row['point']) ? $row['point'] : 0; ?> คะแนน
                                </span>
                            </td>
                            <td>
                                <form action="?id=<?php echo $row['id']; ?>" method="POST" class="d-flex gap-2">
                                    <input type="number" name="point" class="form-control form-control-sm" placeholder="จำนวนแต้ม" required min="1">
                                    <button type="submit" name="action" value="add" class="btn btn-outline-success btn-sm text-nowrap">+ เพิ่ม</button>
                                    <button type="submit" name="action" value="deduct" class="btn btn-outline-danger btn-sm text-nowrap">- หัก</button>
                                </form>
                            </td>
                        </tr>
                       <?php endwhile; ?>
                       <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>