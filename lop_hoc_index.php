<?php
$conn = new mysqli("localhost","root","","test");

if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $conn->query("DELETE FROM lop_hoc WHERE id=$id");
}

$data=$conn->query("SELECT * FROM lop_hoc");
?>

<a href="lop_hoc_add.php">Thêm lớp</a>
<table border=1>
<tr><th>ID</th><th>Tên</th><th>Action</th></tr>

<?php while($r=$data->fetch_assoc()){ ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['name'] ?></td>
<td>
<a href="lop_hoc_edit.php?id=<?= $r['id'] ?>">Sửa</a>
<a href="?delete=<?= $r['id'] ?>">Xoá</a>
</td>
</tr>
<?php } ?>
</table>
