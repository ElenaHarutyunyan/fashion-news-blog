<?php
session_start();
require "db.php";
require "classes/News.php";

$news = new News();

if (isset($_GET['cat'])) {
    $result = $news->getByCategory($conn, $_GET['cat']);
} else {
    $result = $news->getAll($conn);
}
?>
<!DOCTYPE html>
<head>
    <title>Fashion Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a class="logo" href="index.php">FASHION BLOG</a>

    <nav>
        <a href="?cat=Fashion">Fashion</a>
        <a href="?cat=Beauty">Beauty</a>
        <a href="?cat=Runway">Runway</a>
        <a href="?cat=Culture">Culture</a>
    </nav>

    <div>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="add.php">Ավելացնել</a>
            <a href="logout.php">Ելք</a>
        <?php else: ?>
            <a href="login.php">Մուտք</a>
            <a href="register.php">Գրանցում</a>
        <?php endif; ?>
    </div>
</header>

<div class="container">

<?php while ($row = mysqli_fetch_assoc($result)): ?>

    <div class="news">

        <h2>
            <a href="index1.php?id=<?= $row['id'] ?>">
                <?= htmlspecialchars($row['title']) ?>
            </a>
            
        </h2>

        <?php if (!empty($row['image'])): ?>
            <img src="<?= htmlspecialchars($row['image']) ?>">
        <?php endif; ?>

        <p>
            <?= mb_substr(strip_tags($row['text']), 0, 200) ?>...
        </p>

        <a class="read-more" href="index1.php?id=<?= $row['id'] ?>">
            Կարդալ ամբողջը →
        </a>

        <span class="category">
            <?= htmlspecialchars($row['category']) ?>
        </span>

        <?php if (
            isset($_SESSION['user']) &&
            $_SESSION['user']['id'] == $row['user_id']
        ): ?>
            <div class="actions">
                <a href="edit.php?id=<?= $row['id'] ?>">Խմբագրել</a>
                <a href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Ջնջե՞լ նյութը')">
                   Ջնջել
                </a>
            </div>
        <?php endif; ?>

    </div>

<?php endwhile; ?>

</div>

</body>
</html>
