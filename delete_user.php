<?php
include("config.php");
$sql="delete from user where id=
'".$_GET['id']."'";
$res=$conn->exec($sql);
header("Location:page_add_user_admin.php")
?>