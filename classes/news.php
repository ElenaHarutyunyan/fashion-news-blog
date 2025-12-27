<?php
class News
{
    public function add($conn, $title, $text, $category, $user_id, $image)
    {
        $title    = mysqli_real_escape_string($conn, $title);
        $text     = mysqli_real_escape_string($conn, $text);
        $category = mysqli_real_escape_string($conn, $category);

        mysqli_query(
            $conn,
            "INSERT INTO news (title, text, category, user_id, image)
             VALUES ('$title', '$text', '$category', '$user_id', '$image')"
        );
    }

    public function getAll($conn)
    {
        return mysqli_query(
            $conn,
            "SELECT * FROM news ORDER BY id DESC"
        );
    }

    public function getByCategory($conn, $cat)
    {
        $cat = mysqli_real_escape_string($conn, $cat);

        return mysqli_query(
            $conn,
            "SELECT * FROM news WHERE category='$cat' ORDER BY id DESC"
        );
    }

    public function getOne($conn, $id)
    {
        $id = (int)$id;

        return mysqli_query(
            $conn,
            "SELECT * FROM news WHERE id=$id"
        );
    }

    public function update($conn, $id, $title, $text, $category)
    {
        $id       = (int)$id;
        $title    = mysqli_real_escape_string($conn, $title);
        $text     = mysqli_real_escape_string($conn, $text);
        $category = mysqli_real_escape_string($conn, $category);

        mysqli_query(
            $conn,
            "UPDATE news
             SET title='$title', text='$text', category='$category'
             WHERE id=$id"
        );
    }

    public function delete($conn, $id)
    {
        $id = (int)$id;

        mysqli_query(
            $conn,
            "DELETE FROM news WHERE id=$id"
        );
    }
}
