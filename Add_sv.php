<?php
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) die("Lỗi kết nối");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $lop_hoc_id = $_POST['lop_hoc_id'];

    $sql = "INSERT INTO sinh_vien(name,email,phone,lop_hoc_id)
            VALUES('$name','$email','$phone','$lop_hoc_id')";
    $conn->query($sql);
}

$lop = $conn->query("SELECT * FROM lop_hoc");
?>

<form method="POST">
Tên: <input name="name"><br>
Email: <input name="email"><br>
Phone: <input name="phone"><br>

<select name="lop_hoc_id">
<?php while($r=$lop->fetch_assoc()){ ?>
<option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
<?php } ?>
</select><br>

<button name="submit">Thêm</button>
</form>
