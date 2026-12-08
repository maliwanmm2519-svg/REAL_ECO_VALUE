<?php
// MENU: คำขอสมัครสมาชิก
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

// อนุญาตสมาชิก
if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];

    $stmt = $conn->prepare("SELECT * FROM submit_user WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $insert = $conn->prepare("INSERT INTO user (username, password, fullname, phone, point, date)
                                  VALUES (:u, :p, :n, :ph, 0, NOW())");
        $insert->execute([
            ':u'  => $row['username'],
            ':p'  => $row['password'],
            ':n'  => $row['fullname'],
            ':ph' => $row['phone']
        ]);

        $del = $conn->prepare("DELETE FROM submit_user WHERE id = :id");
        $del->execute([':id' => $id]);
    }
    header("Location: page_submit_user.php");
    exit();
}

// ไม่อนุญาตสมาชิก
if (isset($_GET['reject_id'])) {
    $id = $_GET['reject_id'];
    $del = $conn->prepare("DELETE FROM submit_user WHERE id = :id");
    $del->execute([':id' => $id]);

    header("Location: page_submit_user.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำขอสมัครสมาชิก - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">

        <!-- การ์ดหลัก -->
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">🔔 คำขอสมัครสมาชิกใหม่ (รอการอนุญาต)</h4>
            <hr>

            <!-- ตารางคำขอสมัครสมาชิก -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>ชื่อ-สกุล</th>
                            <th>เบอร์โทร</th>
                            <th>วันที่สมัคร</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM submit_user ORDER BY id DESC");
                        $pending_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (count($pending_list) > 0) {
                            foreach ($pending_list as $item) {
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['username']); ?></td>
                            <td><?php echo htmlspecialchars($item['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($item['phone']); ?></td>
                            <td><?php echo htmlspecialchars($item['date']); ?></td>
                            <td>
                                <a href="?approve_id=<?php echo $item['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('อนุญาตให้สมาชิกคนนี้เข้าสู่ระบบใช่หรือไม่?');">✅ อนุญาต</a>
                                <a href="?reject_id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('ไม่อนุญาตและลบคำขอนี้ใช่หรือไม่?');">❌ ไม่อนุญาต</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center text-muted py-4'>ไม่มีคำขอสมัครสมาชิกใหม่ในขณะนี้</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>