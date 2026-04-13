<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box1">
        <h2>All PRODUCTS</h2>
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal">ADD
            PRODUCT</button>
    </div>


    <div class="container">
        <?php

        require_once 'dbcon.php';

        $query = "select * from `card`";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            echo "Ошибка при получении данных" . mysqli_error($connection);
        } else {
            while ($row = mysqli_fetch_array($result)) {
                ?>
                <div class="card" style="width: 18rem;">
                    <img src="<?php echo $row['image']; ?>" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['title']; ?></h5>
                        <p class="card-description"><?php echo $row['description']; ?></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><?php echo $row['price']; ?></li>
                        <li class="list-group-item"><?php echo $row['count']; ?></li>
                    </ul>
                    <a type="button" class="btn btn-info" href="update_data.php?title=<?php echo $row['title']; ?>"> UPDATE </a>
                    <a type="button" class="btn btn-danger" href="delete_data.php?title=<?php echo $row['title']; ?>"> DELETE
                    </a>
                </div>

                <?php
            }
        }

        ?>
    </div>


    <?php

    if (isset($_GET["message"])) {
        echo "<h6 class='error'>" . $_GET["message"] . "</h6>";
    }

    ?>

    <?php

    if (isset($_GET["insert_msg"])) {
        echo
            "<div class='alert alert-success' role='alert'>"
            . $_GET["insert_msg"] .
            "</div>"
        ;
    }

    ?>

    <?php

    if (isset($_GET["update_msg"])) {
        echo
            "<div class='alert alert-success' role='alert'>"
            . $_GET["update_msg"] .
            "</div>"
        ;
    }

    ?>

    <?php

    if (isset($_GET["delete_msg"])) {
        echo
            "<div class='alert alert-danger' role='alert'>"
            . $_GET["delete_msg"] .
            "</div>"
        ;
    }

    ?>

    <form action="insert_data.php" method="post">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Student</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <input type="text" name="description" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="text" name="price" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="count">Count</label>
                            <input type="text" name="count" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="text" name="image" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                        <input type="submit" class="btn btn-dark" name="add_product" value="Add">
                    </div>
                </div>
            </div>
        </div>
    </form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>