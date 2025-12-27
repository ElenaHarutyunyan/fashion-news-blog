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

$images = explode("|", $item['image']);
?>
<!DOCTYPE html>
<head>
    <title><?= htmlspecialchars($item['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a class="logo" href="index.php">← Վերադառնալ</a>
</header>

<div class="container">

    <div class="news single">

        <h1><?= htmlspecialchars($item['title']) ?></h1>

        <div class="image-grid">
            <?php foreach ($images as $img): ?>
                <img src="<?= htmlspecialchars($img) ?>">
            <?php endforeach; ?>
        </div>

        <p class="index1-text">
            <?= nl2br(htmlspecialchars($item['text'])) ?>
        </p>

        <span class="category">
            <?= htmlspecialchars($item['category']) ?>
        </span>

    </div>

</div>

</body>
</html>
