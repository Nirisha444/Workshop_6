<?php
include "db.php";
$id = $_GET['id'];
$conn->prepare("DELETE FROM students WHERE id=?")->execute([$id]);
header("Location: index.php");
