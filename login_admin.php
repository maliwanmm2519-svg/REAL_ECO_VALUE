<?php

session_start();
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login_admin.php');
    exit;
}
include("config.php");

// นับจำนวนคำขอสมัครสมาชิก
$sql_count = "SELECT COUNT(*) FROM submit_user";
$count = $conn->query($sql_count)->fetchColumn();

$id = $_GET['id'] ?? '';
if($id == ''){
    $sql = "SELECT * FROM table_menu WHERE menu_status = 'on' ORDER BY menu_id ASC LIMIT 1";
    $res = $conn->query($sql);
}else{
    $sql = "SELECT * FROM table_menu WHERE menu_id = ? AND menu_status = 'on'";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
}
$row = $res->fetch();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO VALUE</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <style>
    /* เอฟเฟกต์กระจก */
    .glass {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* สีเมื่อเลือกเมนู */
    .sidebar a:hover,
    .sidebar a.active {
        background-color: #dcebe5;
    }
    </style>
</head>

<body class="d-flex flex-column vh-100 w-100 m-0 p-2 overflow-hidden" style="background: linear-gradient(135deg, #e2e8f0, #f8fafc, #dce9e5);">

    <header class="glass d-flex justify-content-between align-items-center text-dark px-3 flex-shrink-0 rounded-4 mb-3" style="height: 65px; z-index: 2;">
        <h2 class="m-0">ECO VALUE</h2>
        <div class="d-flex align-items-center gap-3">
            <span>Admin</span>
            <a href="logout.php" class="btn btn-light">ออกจากระบบ</a>
        </div>
    </header>

    <div class="d-flex flex-grow-1" style="min-height: 0;">

        <aside class="glass sidebar text-dark p-3 flex-shrink-0 rounded-4 me-3" style="width: 230px; overflow-y: auto;">
            <center><h6 class="text-secondary fw-bold mb-3">WORKSPACE</h6></center>
            <hr>

            <?php
            $sql = "SELECT * FROM table_menu WHERE menu_status = 'on' ORDER BY menu_id ASC";
            $res = $conn->query($sql);
            while($arr = $res->fetch()) : ?>
                <a href="index_admin.php?id=<?php echo $arr['menu_id']; ?>"
                class="d-block text-decoration-none p-3 mb-2 rounded <?php echo ($row && $row['menu_id'] == $arr['menu_id']) ? 'active' : ''; ?>"
                style="color: #334155;">
                <?php echo htmlspecialchars($arr['menu_name']); ?>

                <?php if($arr['link'] == 'page_submit_user.php' && $count > 0) : ?>
                    <span class="badge bg-danger rounded-pill"><?php echo $count; ?></span>
                <?php endif; ?>

                </a>
            <?php endwhile; ?>
        </aside>

        <!-- CONTENT : พื้นที่แสดงหน้าด้านขวา -->
        <main class="flex-grow-1 bg-light" style="min-width: 0;">
            <?php if($row) : ?>
                <iframe src="<?php echo htmlspecialchars($row['link']); ?>"
                        class="d-block w-100 h-100 border-0"
                        title="Content">
                </iframe>
            <?php endif; ?>
        </main>

    </div>
</body>
</html>
