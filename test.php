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
    @media print {
        .no-print{
            display: none !important;
        }   
    }
</style>
<script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	exportEnabled: true,
	exportFileName: "Tesla-StockChart",	
	title:{
		text: "Tesla Stock Price - 2016"
	},
	axisY: {
		title: "Price (in USD)"
	},
	data: [{
		type: "column",
		yValueFormatString: "$###0.00", 
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK);?>
	}]
});
chart.render();

}
</script>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()" style="cursor: pointer;">Print</button>
    </div>
<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
<script src="library/canvasjs.min.js"></script>
</body>
</html>