<?php
$conn = new mysqli("localhost","root","","test");

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $conn->query("INSERT INTO lop_hoc(name) VALUES('$name')");
}
?>

<form method="POST">
<input name="name">
<button name="submit">Thêm</button>
</form>
