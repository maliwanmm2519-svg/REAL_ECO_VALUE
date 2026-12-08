<?php
include("config.php");
$sql="delete from table_menu where menu_id=
'".$_GET['id']."'";
$res=$conn->exec($sql);

echo "<script>
    alert('✅ ลบเมนูสำเร็จ!');
    window.location='page_menu.php?id=20';
</script>";

?>