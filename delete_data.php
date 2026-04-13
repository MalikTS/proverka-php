<?php include("dbcon.php"); ?>

<?php
if (isset($_GET["title"])) {
    $title = $_GET["title"];
    $query = "delete from `card` where `title` = '$title'";

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Delete error product <br>" . mysqli_error($connection));
    } else {
        header('location:index.php?delete_msg=Delete product successful!');
    }
}
?>