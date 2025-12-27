<?php
require "db.php";
require "classes/News.php";

$news = new News();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$item = mysqli_fetch_assoc($news->getOne($conn, $id));

if (!$item) {
    echo "Նյութը չի գտնվել";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $item['title'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1><?= $item['title'] ?></h1>
    <p><b>Category:</b> <?= $item['category'] ?></p>

    <p><?= nl2br($item['text']) ?></p>

    <a href="index.php">← Վերադառնալ</a>
</div>

</body>
</html>
