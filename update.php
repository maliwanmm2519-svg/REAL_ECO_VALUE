<?php
include("config.php");

$id = $_GET['id'];
$username = $_POST['username'];
$password = $_POST['password'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];

$sql = "UPDATE user SET
        username = '$username',
        password = '$password',
        fullname = '$fullname',
        phone = '$phone',
        date = NOW()
        WHERE id ='$id'";
$conn->exec($sql);
echo "<script>
    alert('แก้ไขข้อมูลสมาชิกเรียบร้อยแล้ว!');
    window.location='userpage_content.php';
</script>";
exit();
?>