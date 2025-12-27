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
$item = mysqli_fetch_assoc($news->getOne($conn, $id));

if (!$item || $item['user_id'] != $_SESSION['user']['id']) {
    die("Մուտքը արգելված է");
}

if ($_POST) {
    $news->update(
        $conn,
        $id,
        $_POST['title'],
        $_POST['text'],
        $_POST['category']
    );
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Խմբագրում</title>
</head>
<body>

<form method="post">
    <h2>Խմբագրել նյութը</h2>

    <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" required>

    <textarea name="text" required><?= htmlspecialchars($item['text']) ?></textarea>

    <select name="category">
        <option><?= $item['category'] ?></option>
        <option>Fashion</option>
        <option>Beauty</option>
        <option>Runway</option>
        <option>Culture</option>
    </select>

    <button>Պահպանել</button>
</form>

</body>
</html>
