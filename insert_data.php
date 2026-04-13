<?php

    require_once 'dbcon.php';

    if ($_POST["add_product"]) {
        $title       = $_POST["title"];
        $description = $_POST["description"];
        $price       = $_POST["price"];
        $count       = $_POST["count"];
        $image       = $_POST["image"];

        if ($title == "" || empty($title)) {
            header('location:index.php?message=Product title cannot be empty!');
        } else {
            $query = "insert into `card` (`title`, `description`, `price`, `count`,`image`) values ('$title', '$description', '$price', '$count','$image')";
            $result = mysqli_query($connection, $query);

            if (!$result) {
                die("Add error product " . mysqli_error($connection));
            } else {
                header('location:index.php?insert_msg=Add product successful!');
            }
        }
    }

?>