<?php
$conn = mysqli_connect("localhost", "root", "", "fashion-news-blog");
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("Բազայի միացման սխալ");
}
?>
