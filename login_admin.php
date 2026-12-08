<?php
session_start();
include("config.php");

if(isset($_POST['login'])){
    if($_POST['username']){
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = :un AND password = :pa AND role = 'admin'");
        $stmt->execute([
            ':un' => trim($_POST['username']),
            ':pa' => trim($_POST['password'])
        ]);
        $row = $stmt->fetch();

        if($row){
            $_SESSION['id'] = $row['id'];
            $_SESSION['admin_user'] = $row['username'];
            $_SESSION['role'] = 'admin';
            header("Location:index_admin.php");
            exit();
        }
    }
    echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกค้อง กรุณาลองใหม่อีกครั้ง!!');
    window.location='login_admin.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{

        }
        .container{
            background-position: center;
            margin-top: 60px;
            padding: 35px;
        }
        .card{
            margin-top: 40px;
            box-shadow: 0 12px 20px rgba(0, 162, 190, 0.84);
            height: 50vh;
        }
        h1{
            font-size: 45px;
            color: #005780;
            margin-top: 17px;
        }
        .input-box{
            width: 85%;
            height: 35px;
            border-radius: 5px;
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
    <div class="container py-4" style="max-width: 30%;">
        <div class="row justify-content-center">
            <div class="card shadow p-4">
                <center><h1>ADMIN SYSTEM</h1></center>

        <form action="" method="POST" autocomplete="off">
            <center>
            <div class="mb-4">
                <label for="username" class="col-2 col-form-label"></label>
                <div class="mb-6">
                <input class="input-box" type="text" name="username" placeholder="Username" required>
                </div>
            </div>

             <div class="mb-4">
                <label for="password" class="col-2 col-form-label"></label>
                <div class="mb-6">
                <input class="input-box" type="password" name="password" placeholder="Password" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="submit" class="col-2 col-form-label"></label>
                <div class="mb-8">
                <input class="btn-solid btn-anim" style="background: #247ca5;" type="submit" name="login" value="เข้าสู่ระบบ">
                <a href="forgot_password.php" class="btn-solid btn-anim" style="background: #ced8dd;">ลืมรหัสผ่าน</a>
                </div>
            </div>

            </center>
        </form>
            </div>
        </div>
    </div>
</body>
</html>