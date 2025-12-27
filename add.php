<?php
session_start();
require "db.php";
require "classes/News.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$news = new News();
$error = "";

if ($_POST) {

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $images = [];

    foreach ($_FILES['image']['tmp_name'] as $key => $tmp) {

        if ($tmp == "") continue;

        $name = basename($_FILES['image']['name'][$key]);
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($ext, ["jpg","jpeg","png","webp"])) {
            $error = "Թույլատրելի են միայն նկարներ";
            break;
        }

        $path = "uploads/" . time() . "_" . $name;

        if (move_uploaded_file($tmp, $path)) {
            $images[] = $path;
        }
    }

    if (!$error && count($images) > 0) {

        $news->add(
            $conn,
            $_POST['title'],
            $_POST['text'],
            $_POST['category'],
            $_SESSION['user']['id'],
            implode("|", $images)
        );

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Նոր նյութ</title>
</head>
<body>

<form method="post" enctype="multipart/form-data">
    <h2>Նոր նյութ</h2>

    <input type="text" name="title" placeholder="Վերնագիր" required>

    <textarea name="text" placeholder="Նյութի ամբողջական տեքստը" required></textarea>

    <select name="category">
        <option>Fashion</option>
        <option>Beauty</option>
        <option>Runway</option>
        <option>Culture</option>
    </select>

    <input type="file" name="image[]" multiple required>

    <button>Ավելացնել</button>

    <?php if ($error): ?>
        <p style="color:red; text-align:center; margin-top:15px;">
            <?= $error ?>
        </p>
    <?php endif; ?>
</form>

</body>
</html>
