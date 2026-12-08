<?php
include("config.php");

$sql = "SELECT username, point FROM user ORDER BY point DESC";
$res = $conn->query($sql);

$dataPoints = array();
while($arr = $res->fetch()){
	$dataPoints[] = array(
		"label" => $arr['username'],
		"y" => (float)$arr['point']
	);
}
?>
<!DOCTYPE HTML>
<html>
<head>
<meta charset="UTF-8">
<style>
	/* 1. ตั้งค่าซ่อนปุ่มกดตอนสั่งปริ้นลงกระดาษ */
	@media print {
		.no-print {
			display: none !important;
		}
	}
</style>
<script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "GDP per Capita - 2016"
	},
	subtitles: [{
		text: "In USD",
		fontSize: 16
	}],
	axisY: {
		title: "Point"
	},
	data: [{
		type: "column",
		yValueFormatString: "Point#,##0.00",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK);?>
	}]
});
chart.render();

}
</script>
</head>
<body>
	<!-- 2. ปุ่มกดสั่งปริ้น (ใส่ class="no-print" เพื่อซ่อนปุ่มนี้เวลาปริ้น) -->
<div class="no-print" style="text-align: center; margin: 20px 0;">
	<button type="button" onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">
		🖨 พิมพ์กราฟ / บันทึก PDF
	</button>
</div>

<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
<script src="library/canvasjs.min.js"></script>
</body>
</html>