<?php

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Watchlist | litlounge</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            if (isset($_SESSION["u"])) {

            ?>

                <hr />

                <div class="col-12 mt-5 mb-5">
                    <div class="row">
                        <div class="col-12 border border-1 border-primary rounded mb-2">
                            <div class="row">

                                <div class="col-12 mt-2 mb-2 text-center">
                                    <label class="form-label fs-1 fw-bold">Watchlist &hearts;</label>
                                </div>

                                <div class="col-12 col-lg-12 mt-2 mb-2">
                                    <hr />
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="offset-lg-2 col-12 col-lg-6 mt-3 mb-3">
                                            <input type="text" class="form-control" placeholder="Search in Watchlist..." />
                                        </div>
                                        <div class="col-12 col-lg-2 mt-3 mb-3 d-grid">
                                            <button class="btn btn-primary" style="background-color: #0D3B66; border-color: #0D3B66;">Search</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <hr />
                                </div>

                                <div class="col-11 col-lg-2 border-0 border-end border-1 border-primary">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Watchlist</li>
                                        </ol>
                                    </nav>
                                    <nav class="nav nav-pills flex-column">
                                        <a class="nav-link active" aria-current="page" style="background-color: #0D3B66; border-color: #0D3B66;" href="watchlist.php">My Watchlist</a>
                                        <a class="nav-link" href="cart.php">My Cart</a>
                                    </nav>
                                </div>

                                <?php

                                $user = $_SESSION["u"]["email"];

                                $watch_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email` = '" . $user . "'");
                                $watch_num = $watch_rs->num_rows;

                                if ($watch_num == 0) {

                                ?>

                                    <div class="col-12 col-lg-9">
                                        <div class="row">
                                            <div class="col-12 emptyView"></div>
                                            <div class="col-12 text-center">
                                                <label class="form-label fs-1 fw-bold">You have no items in your Watchlist yet.</label>
                                            </div>
                                            <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3">
                                                <a href="home.php" class="btn btn-outline-warning fw-bolder" style=" background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;">Start Shopping</a>
                                            </div>
                                        </div>
                                    </div>

                                <?php

                                } else {

                                ?>

                                    <div class="col-12 col-lg-9">
                                        <div class="row gap-lg-5 ms-lg-5">

                                            <?php

                                            for ($x = 0; $x < $watch_num; $x++) {
                                                $watch_data = $watch_rs->fetch_assoc();

                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id` = '" . $watch_data["product_id"] . "'");
                                                $product_data = $product_rs->fetch_assoc();

                                                $seller_rs = Database::search("SELECT * FROM `user` WHERE `email` = '" . $product_data["user_email"] . "'");
                                                $seller_data = $seller_rs->fetch_assoc();

                                            ?>

                                                <div class="card  mx-0 col-12 mx-lg-0">
                                                    <div class="row g-0">
                                                        <div class="col-md-4 d-flex">

                                                            <?php

                                                            $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id` = '" . $product_data["id"] . "'");
                                                            $image_data = $image_rs->fetch_assoc();

                                                            ?>

                                                            <img src="<?php echo $image_data["code"]; ?>" class="card-img mt-3 mb-3" style="height: 250px; width: auto;" />
                                                        </div>
                                                        <div class="col-md-5 col-lg-6 mt-3 mb-3">
                                                            <div class="justify-content-center">
                                                                <h5 class="card-title"><?php echo $product_data["title"]; ?></h5>

                                                                <?php

                                                                $genre_rs = Database::search("SELECT * FROM `genre` WHERE `id`='" . $product_data["genre_id"] . "'");
                                                                $genre_data = $genre_rs->fetch_assoc();

                                                                $author_rs = Database::search("SELECT * FROM `author` WHERE `id`='" . $product_data["author_id"] . "'");
                                                                $author_data = $author_rs->fetch_assoc();

                                                                ?>

                                                                <span class="card-sub-title">Genre : <?php echo $genre_data["name"]; ?></span>
                                                                &nbsp;&nbsp; | &nbsp;&nbsp;
                                                                <span class="card-sub-title">Author : <?php echo $author_data["name"]; ?></span><br />
                                                                <span class="card-sub-title">Price : </span>&nbsp;&nbsp;
                                                                <span class="card-sub-title">Rs. <?php echo $product_data["price"]; ?>.00</span><br />
                                                                <span class="card-sub-title">Quantity : </span>&nbsp;&nbsp;
                                                                <span class="card-sub-title"><?php echo $product_data["qty"]; ?> Items Available</span><br />
                                                                <span class="card-sub-title">Seller : </span>
                                                                <span class="card-sub-title"><?php echo $seller_data["fname"]; ?></span><br /><br />
                                                                <a href="#" class="col-6 btn btn-danger" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">Buy Now</a></br></br>
                                                                <a href="#" class="col-6 btn btn-danger" style=" height:35px;">Add To Cart</a></br></br>

                                                                <a href="#" class="col-6 btn btn-danger" style="height:35px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;"
                                                                    onclick='removeFromWatchlist(<?php echo $watch_data["id"] ?>);'>Remove</a>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php

                                            }

                                            ?>

                                        </div>
                                    </div>

                                <?php

                                }

                                ?>

                            </div>
                        </div>
                    </div>
                </div>

            <?php

            } else {

                header("Location:index.php");
            }

            ?>


            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>