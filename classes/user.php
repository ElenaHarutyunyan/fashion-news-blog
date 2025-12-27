<?php
class User
{
    public function register($conn, $username, $password)
    {
        $username = mysqli_real_escape_string($conn, $username);

        $check = mysqli_query(
            $conn,
            "SELECT id FROM users WHERE username='$username'"
        );

        if (mysqli_num_rows($check) > 0) {
            return "exists";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query(
            $conn,
            "INSERT INTO users (username, password)
             VALUES ('$username', '$hash')"
        );

        return "ok";
    }

    public function login($conn, $username, $password)
    {
        $username = mysqli_real_escape_string($conn, $username);

        $res = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE username='$username'"
        );

        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}
