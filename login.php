<?php
session_start();
require "db.php";
require "classes/User.php";

$user = new User();
$error = "";

if ($_POST) {
    $res = $user->login(
        $conn,
        $_POST['username'],
        $_POST['password']
    );

    if ($res) {
        $_SESSION['user'] = $res;
        header("Location: index.php");
        exit;
    } else {
        $error = "Սխալ մուտքանուն կամ գաղտնաբառ";
    }
}
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Մուտք</title>
</head>
<body>

<form method="post">
    <h2>Մուտք</h2>

    <input name="username" placeholder="Մուտքանուն" required>
    <input type="password" name="password" placeholder="Գաղտնաբառ" required>

    <button>Մուտք գործել</button>

    <?php if ($error): ?>
        <p style="color:red; text-align:center; margin-top:15px;">
            <?= $error ?>
        </p>
    <?php endif; ?>
</form>

</body>
</html>
