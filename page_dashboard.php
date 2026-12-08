<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}
include("config.php");

// ดึงข้อมูลคะแนนสมาชิก
$sql = "SELECT material_name, weight FROM material ORDER BY weight DESC";
$res = $conn->query($sql);

$dataPoints = array();
while($arr = $res->fetch()){
    $dataPoints[] = array(
        "label" => $arr['material_name'],
        "y" => (float)$arr['weight']
    );
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ECO VALUE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อและปุ่มพิมพ์ -->
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0">Dashboard</h4>
                <button type="button" onclick="window.print()" class="btn btn-success no-print">
                    🖨 พิมพ์รายงาน
                </button>
            </div>
            <hr>

            <!-- กราฟ -->
            <div id="chartContainer" style="height: 370px; width: 100%;"></div>

        </div>
    </div>

<script src="library/canvasjs.min.js"></script>

<!-- แสดงกราฟ -->
<script>
window.onload = function () {
    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: {
            text: "จำนวณของเก่าทั้งหมด"
        },
        axisY: {
            title: "กิโลกรัม"
        },
        data: [{
            type: "column",
            yValueFormatString: "#,##0 กิโลกรัม",
            dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
        }]
    });
    chart.render();
}
</script>

</body>
</html>