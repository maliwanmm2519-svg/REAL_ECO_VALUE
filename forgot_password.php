
<?php
include("config.php");

if(isset($_POST['reset_password'])){
    $username = trim($_POST['username']);
    $new_pass = trim($_POST['new_password']);

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = :un");
    $stmt->execute([
        ':un' => $username
    ]);
    $row = $stmt->fetch();

    if($row){
        $stmt_update = $conn->prepare("UPDATE user SET password = :pa WHERE id = :id");
        $stmt_update->execute([
            ':pa' => $new_pass,
            ':id' => $row['id']
        ]);
        if($row['role'] === 'admin'){
            echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ!');
            window.location='login_admin.php';
            </script>";
        }
        else{
            echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ!');
            window.location='login_user.php';
            </script>";
        }
        exit();
    }else{
        echo "<script>alert('ไม่พบชื่อผู้ใช้กรุณาลองใหม่อีกครั้ง!!');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ECO VALUE</title>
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
            box-shadow: 0 12px 20px rgba(8, 177, 112, 0.84);
            height: 60vh;
        }
        h1{
            font-size: 50px;
            color: #045846;
            margin-top: 14px;
        }
        .input-box{
            width: 85%;
            height: 35px;
            border-radius: 5px;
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
        <div class="card shadow p-4">
            <center><h1>ลืมรหัสผ่าน</h1></center>
             <form action="" method="POST">
            <center>
            <div class="mb-4">
                <label for="username" class="col-2 col-form-label"></label>
                <div class="mb-6">
                <input class="input-box" type="text" name="username" placeholder="Username" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="new_password" class="col-2 col-form-label"></label>
                <div class="mb-6">
                <input class="input-box" type="password" name="new_password" placeholder="New password" required>
                </div>
            </div>
        
            <div class="mb-4">
                <label for="submit" class="col-2 col-form-label"></label>
                <div class="mb-8">
                <input class="btn-solid btn-anim" style="background: #247ca5;" type="submit" name="reset_password" value="ยืนยัน">
                <a href="login_user.php" class="btn-solid btn-anim" style="background: #ced8dd;">ย้อนกลับ</a>
                </div>
            </div>

            </center>
        </form>
        </div>
    </div>
</body>
</html>
