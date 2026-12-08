<?php 
include("config.php");

if(isset($_POST['submit'])) {
     
$id = $_GET['id'];
$title = $_POST['title'];
$detail = $_POST['detail'];
$img = $_FILES['img']['name'];

if ($img != "") {
    move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);
    $sql = "UPDATE promotion SET title='$title', detail='$detail', img='$img' WHERE id='$id'";
} else {
    $sql = "UPDATE promotion SET title='$title', detail='$detail' WHERE id='$id'";
}

$conn->exec($sql);
header("Location: add_promotion.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกใหม่</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F8FAFC; color: #334155;">

    <div class="container-fluid p-4">
        <div class="card bg-white shadow-sm rounded-4 p-4">

            <!-- หัวข้อ -->
            <h4 class="mb-3">แก้ไขข้อมูลโปรโมชั่น</h4>
            <hr>

            <?php
            $id = $_GET['id'];
            $sql = "SELECT * FROM promotion WHERE id = ?";
            $res = $conn->prepare($sql);
            $res->execute([$id]);
            $arr = $res->fetch();
            ?>

            <!-- ฟอร์มแก้ไขโปรโมชั่น -->
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">ลำดับ</label>
                    <input type="number" name="id" class="form-control"
                    value="<?php echo $arr['id']; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">โปรโมชั่น</label>
                    <input type="text" name="title" class="form-control"
                    value="<?php echo htmlspecialchars($arr['title']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">รายละเอียด</label>
                    <input type="text" name="detail" class="form-control"
                    value="<?php echo htmlspecialchars($arr['detail']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพปัจจุบัน</label>
                    <div class="mb-2">
                        <img src="image/<?php echo htmlspecialchars($arr['img']); ?>" width="150" class="rounded">
                    </div>
                    <input type="file" name="img" class="form-control">
                </div>

                <input type="submit" name="submit" class="btn btn-success" value="บันทึก">
                <input type="reset" name="reset" class="btn btn-warning" value="ล้าง">
                <a href="add_promotion.php" class="btn btn-secondary">ย้อนกลับ</a>

            </form>

            <hr>

            <!-- ตารางโปรโมชั่น -->
            <h5 class="mb-3">รายการโปรโมชั่น</h5>

            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ลำดับ</th>
                            <th>รูปภาพ</th>
                            <th>โปรโมชั่น</th>
                            <th>รายละเอียด</th>
                            <th>Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM promotion";
                        $res = $conn->query($sql);
                        while($arr = $res->fetch()) :
                        ?>
                        <tr>
                            <td><?php echo $arr['id']; ?></td>
                            <td>
                                <img src="image/<?php echo htmlspecialchars($arr['img']); ?>" width="80" class="rounded">
                            </td>
                            <td><?php echo htmlspecialchars($arr['title']); ?></td>
                            <td><?php echo htmlspecialchars($arr['detail']); ?></td>
                            <td>
                                <a href="delete_promotion.php?id=<?php echo $arr['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('คุณแน่ใจว่าต้องการลบโปรโมชั่นนี้หรือไม่?');">Delete</a>

                                <a href="edit_promotion.php?id=<?php echo $arr['id']; ?>"
                                class="btn btn-warning btn-sm">Edit</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>