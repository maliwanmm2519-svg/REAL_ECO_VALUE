<?php include("config.php");?>
<?php $page = $_GET['page'] ?? '';?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title></title>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="bootstrap/css/simpleGridTemplate.css" rel="stylesheet" type="text/css">
<style>
    body{
    background: #00000000;
    }
  .gallery{
    margin-top: 35px;
    background: #00000000;
  }
.thumbnail {
	width: 23%;
	text-align: center;
	margin-top: 35px;
	background-color: #F8F8F8;
	padding-bottom: 20px;
	margin-left: 1%;
	margin-right: 1%;
	border-radius: 3px;
	padding-top: 20px;
	border-bottom: 4px solid #074432;
}
.title{
  font-size: 35px;
  margin-left: 50px;
}
</style>
</head>
<body> 
  <div class="gallery">
    <?php 
    $sql = "SELECT * FROM promotion ORDER BY id DESC";
    $res = $conn->query($sql);
    while($arr = $res->fetch()){
      ?>
    <div class="thumbnail"><a href="#"><img src="image/<?php echo $arr['img'];?>" alt="" width="320"/></a>
      <h4 class="title"  style="color: #0e3b2c;"><?php echo $arr['title'];?></h4>
      <p class="tag"></p>
      <p class="text_column"></p>
</div>
      <?php
    }
    ?>
    </div>
</body>
</html>
