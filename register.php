<?php include("config.php");

if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $fullname = trim($_POST['fullname']); 
    $phone = trim($_POST['phone']); 

    if($password !== $confirm_password){
        echo "<script>alert('รหัสผ่านไม่ตรงกันกรุณาลองใหม่อีกครั้ง!!');
        window.history.back();
        </script>";
        exit();
    }

    $chk_user = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $chk_user->execute([$username]);
    
    $chk_sunmit = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $chk_sunmit->execute([$username]);

    if($chk_user->fetch() || $chk_sunmit){
        echo "<script>alert('');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO submit_user(username, password, fullname, phone, date)
                          VALUES(?, ?, ?, ?, NOW())");
    $stmt->execute([$username, $password, $fullname, $phone]);

    echo "<script>alert('บันทึกข้อมูลการสมัครสมาชิกสำเร็จ!')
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
    <title>สมัครสมาชิกใหม่</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            align-items: center;
            justify-content: center;
        }
        .card-box{
            background-color: #ffffff;
            box-shadow: 0 2px 8px #6d6d6daf;
            margin: 80px;
            padding: 15px 15px 15px;
            width: 45%;
            height: 70vh;
            border-radius: 8px;
        }
        .logo{
            color: #014430;
            font-size: 55px;
            text-shadow: #000;
        }
        .input-box{
            width: 100%;
            height: 35px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .btn-anim{
            width: 65px;
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            color: #ff;
            box-shadow:0 2px 4px #055f44;
        }
        .btn-anim{
            transform: scale(0.97);
            box-shadow: #09996e;
        }
    </style>
</head>
<body>
    <center>
    <div class="container">
        <div class="card-box">
            <h1 class="logo fw-bold">WELCOME</h1>
            <form action="" method="POST">
             <div class="mb-4">
                <label for="username" class="col-2 col-form-label"></label>
                <div class="col-9">
                    <input type="text" class="input-box" name="username" placeholder="Username" required>
                </div>
             </div>

             <div class="mb-4">
                <label for="password" class="col-2 col-form-label"></label>
                <div class="col-9">
                    <input type="password" class="input-box" name="password" placeholder="Password" 
                    pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{8,}" title="รหัสผ่านต้องไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                </div>
             </div>

             <div class="mb-4">
                <label for="confirm_password" class="col-2 col-form-label"></label>
                <div class="col-9">
                    <input type="password" class="input-box" name="confirm_password" placeholder="Confirm_password" required>
                </div>
             </div>

             <div class="mb-4">
                <label for="fullname" class="col-2 col-form-label"></label>
                <div class="col-9">
                    <input type="text" class="input-box" name="fullname" placeholder="ชื่อ-นามสกุล" required>
                </div>
             </div>

             <div class="mb-4">
                <label for="phone" class="col-2 col-form-label"></label>
                <div class="col-9">
                    <input type="text" class="input-box" name="phone" placeholder="เบอร์โทร" required>
                </div>
             </div>

             <div class="mb-4">
                <label for="submit" class="col-2 col-form-label"></label>
                <div class="col-5">
                    <input type="submit" class="btn-solid btn-anim" name="submit" value="LOGIN">
                    <a href="login_user.php" class="btn-solid btn-anim">ย้อนกลับ</a>
                </div>
             </div>

            </form>
        </div>
    </div>
    </center>
</body>
</html>