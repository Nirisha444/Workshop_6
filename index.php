<?php
include "db.php";
$students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Student List</h2>
<a href="add.php">Add Student</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $s) { ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['name'] ?></td>
    <td><?= $s['email'] ?></td>
    <td><?= $s['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $s['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>



