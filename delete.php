<?php
session_start();
require "db.php";
require "classes/News.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$news = new News();
$id = (int)$_GET['id'];

$news->delete($conn, $id);

header("Location: index.php");
