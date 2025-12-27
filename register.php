<?php
require "db.php";
require "classes/User.php";

$user = new User();
$error = "";

if ($_POST) {
    $result = $user->register(
        $conn,
        $_POST['username'],
        $_POST['password']
    );

    if ($result === "exists") {
        $error = "Այս մուտքանունը արդեն գոյություն ունի";
    } else {
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Գրանցում</title>
</head>
<body>

<form method="post">
    <h2>Գրանցում</h2>

    <input name="username" placeholder="Մուտքանուն" required>
    <input type="password" name="password" placeholder="Գաղտնաբառ" required>

    <button>Գրանցվել</button>

    <?php if ($error): ?>
        <p style="color:red; text-align:center; margin-top:15px;">
            <?= $error ?>
        </p>
    <?php endif; ?>
</form>

</body>
</html>
