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
  *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  body{
    background-image: url('https://images.pexels.com/photos/5483233/pexels-photo-5483233.jpeg?cs=srgb&dl=pexels-cottonbro-5483233.jpg&fm=jpg');
    background-color: #ffffff;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
  .navbar{
    width: 100%;
    height: 10vh;
    text-align: start;
    background: #f8f8f8fd;
  }
  .container{
    width: 150%;
    background: #00000000;
  }
  .brand{
    font-weight: bold;
    position: start;
    font-size: 45px;
    color: #0b5f4a;
    text-shadow: 0 2px 4px rgba(211, 243, 229, 0.73);
    margin-left: 14px;
  }
  
  .gallery{
    margin-top: 35px;
    background: #00000000;
  }
 .badge{
  width: 180px;
  height: 48px;
 }
 .btn-anim{
  transition: transform 0.18s ease; 
  box-shadow: 0.18s ease; 
  background: 0.18s ease;
 }
 .btn-anim:hover{
  color: #fff;
  transform: translateY(-4px);
  filter: brightness(1.1);
  box-shadow: 0 2px 8px rgba(155, 226, 190, 0.72);
 }
 .btn-anim:active{
  transform: scale(0.97); 
  color: #fff;
 }

</style> 
</head>
<body>
      <nav class="navbar">
        <h2 class="brand">ECO VALUE</h2>
        <div>
            <a href="homepage.php" class="btn-solid btn-anim" style="background: #277562; width: 80px; color: #000;">HOME</a>
            <a href="?page=promo_page.php" class="btn-solid btn-anim" style="background: #56b392; width: 80px; color: #000;">โปรโมชั่น</a>
            <a href="login_user.php" class="btn-solid btn-anim" style="background: #8fddcc; width: 80px; margin-right: 15px; color: #000;">LOGIN</a>
      </div>
</nav>
<div class="container">
    <?php if ($page == ''): ?>
         <div class="container">
          <?php else: ?>
            <div>
                <iframe src="<?php echo htmlspecialchars($page); ?>" style="width: 100%; height: 90vh; border: 0; display: block;"></iframe>
            </div>
    <?php endif; ?>
</div>
</body>
</html>
