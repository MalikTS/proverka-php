<?php include("header.php"); ?>
<?php include("dbcon.php");  ?>

<?php

    if (isset($_GET['title'])) {
        $title = $_GET['title'];
        require_once 'dbcon.php';

        $query = "select * from `card` where `title` = '$title'";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            echo "Ошибка при изменении данных" . mysqli_error($connection);
        } else {
            $row = mysqli_fetch_assoc($result);
        }
    }

?>

<?php

    if (isset($_POST['update_card'])) {
        if (isset($_GET["title_new"])) {
            $title_new = $_GET["title_new"];
        }

        $title = $_POST["title"];
        $description = $_POST["description"];
        $price = $_POST["price"];
        $count = $_POST["count"];
        $image = $_POST["image"];

        $query = "update `card` set `title` = '$title', `description` = '$description', `price` = '$price', `count` = '$count', `image` = '$image' where `title` = '$title_new'";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("Update error product <br>" . mysqli_error($connection));
        } else {
            header('location:index.php?update_msg=Update product successful!');
        }
    }

?>


<form action="update_data.php?title_new=<?php echo $title ?>" method="post">
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" value="<?php echo $row['title'] ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <input type="text" name="description" value="<?php echo $row['description'] ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="text" name="price" value="<?php echo $row['price'] ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="count">Count</label>
                        <input type="text" name="count" value="<?php echo $row['count'] ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="text" name="image" value="<?php echo $row['image'] ?>" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-dark" name="update_card" value="Add">
                </div>
            </div>
        </div>
    </div>
</form>


<?php include("footer.php"); ?>