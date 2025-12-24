<?php
include "db.php";
$id = $_GET['id'];
$s = $conn->query("SELECT * FROM students WHERE id=$id")->fetch();

if (isset($_POST['update'])) {
    $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?")
         ->execute([$_POST['name'], $_POST['email'], $_POST['course'], $id]);
    header("Location: index.php");
}
?>

<h2>Edit Student</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?= $s['name'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $s['email'] ?>"><br>
    Course: <input type="text" name="course" value="<?= $s['course'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>



