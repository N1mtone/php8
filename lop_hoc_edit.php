<?php
$conn = new mysqli("localhost","root","","test");

$id=$_GET['id'];
$data=$conn->query("SELECT * FROM lop_hoc WHERE id=$id")->fetch_assoc();

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $conn->query("UPDATE lop_hoc SET name='$name' WHERE id=$id");
    header("Location: lop_hoc_index.php");
}
?>

<form method="POST">
<input name="name" value="<?= $data['name'] ?>">
<button name="submit">Cập nhật</button>
</form>
