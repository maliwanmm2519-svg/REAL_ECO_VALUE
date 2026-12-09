<?php
// MENU: ประวัติการบันทึกของเก่า
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");
$sql = "SELECT * FROM material_log ORDER BY id DESC";
$result = $conn->query($sql);

// ดึงประเภทของเก่า
$sql_material = "SELECT * FROM material";
$result_material = $conn->query($sql_material);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการบันทึกของเก่า - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">

        <!-- การ์ดหลัก -->
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">📋 ประวัติการบันทึกของเก่า</h4>
            <hr>

            <!-- ตัวกรองและค้นหา -->
            <div class="d-flex gap-2 mb-3">
                <select id="filter" onchange="filterTable()" class="form-select w-auto">
                    <option value="">ทุกประเภท</option>
                    <?php while ($material = $result_material->fetch(PDO::FETCH_ASSOC)) : ?>
                        <option value="<?php echo htmlspecialchars($material['material_name']); ?>">
                            <?php echo htmlspecialchars($material['material_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="text" id="search" onkeyup="searchTable()" class="form-control" placeholder="ค้นหา...">
            </div>

            <!-- ตารางประวัติ -->
            <div class="table-responsive">
                <table id="myTable" class="table table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Admin</th>
                            <th>ประเภทของเก่า</th>
                            <th>การดำเนินการ</th>
                            <th>น้ำหนัก</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['material_name']); ?></td>
                            <td>
                                <?php if($row['action'] == 'add') : ?>
                                    <span class="badge bg-success">เพิ่ม</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">หัก</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo number_format($row['weight'], 2); ?> กก.</td>
                            <td><?php echo $row['date']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- ระบบค้นหา -->
<script>
function searchTable() {
    let search = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#myTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(search) ? "" : "none";
    });
}
</script>

<!-- ระบบตัวกรอง -->
<script>
function filterTable() {
    let filter = document.getElementById("filter").value;
    let rows = document.querySelectorAll("#myTable tbody tr");

    rows.forEach(row => {
        row.hidden = !(filter == "" || row.cells[2].innerText == filter);
    });
}
</script>

</body>
</html>
