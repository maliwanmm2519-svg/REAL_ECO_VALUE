<?php
session_start();
include("config.php");

if(isset($_POST['login'])){
    if($_POST['username']){
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = :u AND password = :p AND role = 'user'");
        $stmt->execute([
            ':u' => trim($_POST['username']),
            ':p' => trim($_POST['password']),
        ]);
        $row = $stmt->fetch();

        if($row){
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = 'user';
            header("Location:index_user.php");
            exit();
        }
    }
    echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง!!');
    window.location='login_user.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login_user</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body{

        }
        .container{
            background-position: center;
            margin-top: 60px;
            padding: 35px;
        }
        .card{
            margin-top: 30px;
            padding: 25px;
            box-shadow: 0 12px 20px rgba(8, 177, 112, 0.84);
            height: 50vh;
        }
        h1{
            font-size: 50px;
            color: #056b55;
            margin-top: 14px;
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
        .links{
            margin-bottom: 12px;                                                 
        }
        
    </style>
</head>
<body>
    <div class="container py-4" style="max-width: 30%;">
        <div class="row justify-content-center">
            <div class="card shadow p-4">
                <center><h1>ECO VALUE</h1></center>

        <form action="" method="POST">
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
                &nbsp;&nbsp;
                <a href="homepage.php" class="btn-solid btn-anim" style="background: #6fa9c4;">หน้าหลัก</a>
                </div>
                <a href="register.php" class="links" style="fint-size: 16px;">สมัครสมาชิก</a> &nbsp;&nbsp;
                <a href="forgot_password.php" class="links" style="font-size: 16px;">ลืมรหัสผ่าน</a>
            </div>


            </center>
        </form>
            </div>
        </div>
    </div>
</body>
</html>