<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$id = (int)$_GET['id'];

$conn->query("DELETE FROM posts WHERE id=$id");

header("Location: index.php");
exit();
